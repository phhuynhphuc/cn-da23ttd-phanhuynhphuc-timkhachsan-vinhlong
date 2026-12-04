<?php
declare(strict_types=1);

// No application bootstrap, credentials or real database connection is loaded.
if (!function_exists('mb_strtolower')) { function mb_strtolower(string $s): string { return strtolower($s); } }
class AccountDb extends PDO {
    public array $rows = [];
    public array $snapshot = [];
    public bool $transaction = false;
    public bool $failUpdate = false;
    public function __construct() {}
    public function beginTransaction(): bool { $this->snapshot=$this->rows; return $this->transaction=true; }
    public function commit(): bool { $this->transaction=false; return true; }
    public function rollBack(): bool { $this->rows=$this->snapshot; $this->transaction=false; return true; }
    public function inTransaction(): bool { return $this->transaction; }
    public function prepare(string $query, array $options=[]): PDOStatement|false { return new AccountStatement($this, $query); }
}
class AccountStatement extends PDOStatement {
    private array $result=[];
    public function __construct(private AccountDb $db, private string $sql) {}
    public function execute(?array $params=null): bool {
        $p=$params ?? [];
        if (str_starts_with($this->sql, 'SELECT')) {
            $this->result=array_values(array_filter($this->db->rows, function($r) use ($p) {
                if (str_contains($this->sql, 'FOR UPDATE')) return $r['vai_tro']==='admin' || in_array($r['id'], $p, true);
                if ($r['da_xoa_luc'] !== null) return false;
                return str_contains($this->sql, 'email=?') ? $r['email']===$p[0] : $r['id']===$p[0];
            }));
        } elseif (str_starts_with($this->sql, 'UPDATE')) {
            if ($this->db->failUpdate) throw new PDOException('Simulated outage');
            $id=$p[count($p)-1];
            $r=&$this->db->rows[$id];
            if (str_contains($this->sql, 'da_xoa_luc=CURRENT_TIMESTAMP')) {
                $r=array_replace($r, ['da_xoa_luc'=>'2030-01-01', 'hoat_dong'=>0, 'ho_ten'=>$p[0], 'email'=>$p[1], 'mat_khau'=>$p[2], 'so_dien_thoai'=>null, 'vai_tro'=>'user']);
            } else { $r['hoat_dong']=$p[0]; }
            $r['phien_ban_xac_thuc']++;
        } else { throw new RuntimeException('Unexpected SQL'); }
        return true;
    }
    public function fetchAll(int $mode=PDO::FETCH_DEFAULT, mixed ...$args): array { return $this->result; }
    public function fetch(int $mode=PDO::FETCH_DEFAULT, int $orientation=PDO::FETCH_ORI_NEXT, int $offset=0): mixed { return array_shift($this->result) ?: false; }
}
$db=new AccountDb();
function pdo(): PDO { return $GLOBALS['db']; }
function check(bool $ok, string $label): void { if (!$ok) throw new RuntimeException($label); }
function rejected(callable $fn, string $label): void {
    try { $fn(); } catch (DomainException) { return; }
    throw new RuntimeException($label);
}
function auth(): ?array {
    $u=$_SESSION['user'] ?? null;
    if (!$u) return null;
    $current=(new NguoiDungModel())->timTheoId((int)$u['id']);
    return $current && $current['hoat_dong'] ? $current : null;
}
function csrf_check(): void { if (($_POST['_csrf'] ?? '') !== 'valid') throw new DomainException('CSRF'); }
function require_admin(): void { if ((auth()['vai_tro'] ?? '') !== 'admin') throw new DomainException('Forbidden'); }
function flash(string $key, ?string $value=null): ?string { $_SESSION['flash'][$key]=$value; return null; }
class TestRedirect extends RuntimeException {}
function redirect(string $url): void { throw new TestRedirect($url); }
$temp=sys_get_temp_dir().'/vinhlong-account-'.bin2hex(random_bytes(6));
mkdir($temp.'/views/auth', 0777, true);
mkdir($temp.'/views/admin', 0777, true);
file_put_contents($temp.'/views/auth/login.php', '<?php $GLOBALS["loginError"]=$error;');
file_put_contents($temp.'/views/admin/users.php', '<?php');
define('APP', $temp);
require __DIR__.'/../app/models/NguoiDungModel.php';
require __DIR__.'/../app/controllers/AuthController.php';
require __DIR__.'/../app/controllers/AdminController.php';
session_start();
function fixtures(): void {
    global $db;
    $db->rows=[];
    foreach ([1=>'admin', 2=>'user', 3=>'admin'] as $id=>$role) {
        $db->rows[$id]=['id'=>$id,'email'=>"u$id@example.invalid",'ho_ten'=>'Test', 'mat_khau'=>password_hash('correct-password', PASSWORD_DEFAULT),
            'vai_tro'=>$role,'hoat_dong'=>1,'da_xoa_luc'=>null,'phien_ban_xac_thuc'=>0,'so_dien_thoai'=>null];
    }
    $_SESSION=[]; $_POST=['_csrf'=>'valid']; $_SERVER['REQUEST_METHOD']='POST';
}
try {
    fixtures(); $model=new NguoiDungModel();
    $db->rows[2]['hoat_dong']=0;
    $_POST+=['email'=>'u2@example.invalid','password'=>'wrong'];
    (new AuthController())->login();
    check($GLOBALS['loginError']==='Email hoặc mật khẩu không đúng.' && empty($_SESSION['user']), 'Wrong password reveals lock or creates session');
    $_POST['password']='correct-password';
    (new AuthController())->login();
    check($GLOBALS['loginError']==='Tài khoản của bạn đã bị khóa' && empty($_SESSION['user']), 'Locked correct password not handled');
    $db->rows[2]['hoat_dong']=1;
    try { (new AuthController())->login(); } catch (TestRedirect) {}
    check(($_SESSION['user']['id'] ?? 0)===2, 'Active account cannot login');
    rejected(fn()=>$model->quanLyTaiKhoan(2,3,'delete'), 'Non-admin deleted account');
    rejected(fn()=>$model->quanLyTaiKhoan(1,1,'delete'), 'Self deletion accepted');
    rejected(fn()=>$model->quanLyTaiKhoan(1,99,'delete'), 'Missing account accepted');
    $db->rows[1]['hoat_dong']=0;
    rejected(fn()=>$model->quanLyTaiKhoan(1,3,'delete'), 'Inactive admin deleted last admin');
    $db->rows[1]['hoat_dong']=1;
    $db->failUpdate=true;
    try { $model->quanLyTaiKhoan(1,2,'delete'); } catch (PDOException) {}
    check($db->rows[2]['da_xoa_luc']===null && !$db->inTransaction(), 'Failure not rolled back');
    $db->failUpdate=false;
    $_SESSION['user']=['id'=>1]; $_POST=['id'=>'2','action'=>'delete','_csrf'=>'bad','confirm_delete'=>'1'];
    rejected(fn()=>(new AdminController())->users(), 'Invalid CSRF accepted');
    $_POST['_csrf']='valid'; unset($_POST['confirm_delete']);
    try { (new AdminController())->users(); } catch (TestRedirect) {}
    check($db->rows[2]['da_xoa_luc']===null, 'Deletion without confirmation');
    $_POST['confirm_delete']='1';
    try { (new AdminController())->users(); } catch (TestRedirect) {}
    check($db->rows[2]['da_xoa_luc']!==null && $db->rows[2]['phien_ban_xac_thuc']===1, 'Deletion did not revoke session');
    check($model->timTheoId(2)===null && $model->timDangNhap('u2@example.invalid')===null, 'Deleted account still accessible');
    check(!password_verify('correct-password',$db->rows[2]['mat_khau']) && $db->rows[2]['so_dien_thoai']===null, 'Credentials retained');
    rejected(fn()=>$model->quanLyTaiKhoan(1,2,'toggle'), 'Deleted account reactivated');
    $model->quanLyTaiKhoan(1,3,'toggle');
    check(!$db->rows[3]['hoat_dong'] && $db->rows[3]['phien_ban_xac_thuc']===1, 'Lock failed');
    echo "PASS account management: login privacy, locked login, admin authorization, CSRF, confirmation, self protection, rollback, soft deletion and session version\n";
} finally {
    unlink($temp.'/views/auth/login.php'); unlink($temp.'/views/admin/users.php');
    rmdir($temp.'/views/auth'); rmdir($temp.'/views/admin'); rmdir($temp.'/views'); rmdir($temp);
}
