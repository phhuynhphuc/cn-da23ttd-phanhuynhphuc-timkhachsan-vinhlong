<?php
declare(strict_types=1);
require __DIR__.'/account_management_test.php';

// Exercise real SQL and FK retention in memory. SQLite has no FOR UPDATE;
// serialization of concurrent administrators still needs MySQL integration testing.
class AccountSqlDb extends PDO {
    public function __construct() { parent::__construct('sqlite::memory:'); $this->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); }
    public function prepare(string $query, array $options=[]): PDOStatement|false {
        return parent::prepare(str_replace(' FOR UPDATE', '', $query), $options);
    }
}
$db=new AccountSqlDb();
$db->exec('PRAGMA foreign_keys=ON');
$db->exec('CREATE TABLE nguoi_dung (
    id INTEGER PRIMARY KEY, ho_ten TEXT, email TEXT UNIQUE, so_dien_thoai TEXT UNIQUE,
    mat_khau TEXT, vai_tro TEXT, hoat_dong INTEGER, da_xoa_luc TEXT,
    phien_ban_xac_thuc INTEGER DEFAULT 0, tai_khoan_mau INTEGER DEFAULT 0, created_at TEXT)');
foreach (['danh_gia'=>'CASCADE','lich_su_xem'=>'CASCADE','dat_phong'=>'RESTRICT'] as $table=>$rule) {
    $db->exec("CREATE TABLE $table (id INTEGER PRIMARY KEY, nguoi_dung_id INTEGER NOT NULL REFERENCES nguoi_dung(id) ON DELETE $rule, payload TEXT)");
}
$insert=$db->prepare('INSERT INTO nguoi_dung (id,ho_ten,email,mat_khau,vai_tro,hoat_dong) VALUES (?,?,?,?,?,1)');
foreach ([1=>'admin',2=>'user',3=>'admin'] as $id=>$role) $insert->execute([$id,'Test',"u$id@example.invalid",password_hash('correct-password',PASSWORD_DEFAULT),$role]);
foreach (['danh_gia','lich_su_xem','dat_phong'] as $table) $db->exec("INSERT INTO $table VALUES (1,2,'retained business data')");
$model=new NguoiDungModel();
check(count($model->tatCa())===3, 'SQL account listing');
check($model->timDangNhap('u2@example.invalid')['id']===2, 'SQL login lookup');
rejected(fn()=>$model->quanLyTaiKhoan(2,3,'delete'),'SQL unauthorized delete');
rejected(fn()=>$model->quanLyTaiKhoan(1,1,'delete'),'SQL self delete');
$model->quanLyTaiKhoan(1,2,'delete');
foreach (['danh_gia','lich_su_xem','dat_phong'] as $table) {
    check($db->query("SELECT payload FROM $table WHERE nguoi_dung_id=2")->fetchColumn()==='retained business data', 'SQL business history changed');
}
check($model->timTheoId(2)===null && $model->timTheoEmail('u2@example.invalid')===null, 'SQL deleted user lookup');
check(count($model->tatCa())===2, 'SQL deleted user listing');
check((int)$db->query('SELECT phien_ban_xac_thuc FROM nguoi_dung WHERE id=2')->fetchColumn()===1,'SQL session revocation');
rejected(fn()=>$model->quanLyTaiKhoan(1,2,'toggle'),'SQL restore deleted user');
$model->quanLyTaiKhoan(1,3,'toggle');
check((int)$model->timTheoId(3)['hoat_dong']===0,'SQL lock');
$model->quanLyTaiKhoan(1,3,'toggle');
check((int)$model->timTheoId(3)['hoat_dong']===1,'SQL unlock');
echo "PASS real SQLite SQL: foreign keys and business history retained, deleted lookup excluded, permissions, lock/unlock, session version\n";

$insert->execute([4, 'Owner', 'admin@vinhlong.local', password_hash('owner-password', PASSWORD_DEFAULT), 'admin']);
rejected(fn() => $model->quanLyTaiKhoan(3, 4, 'toggle'), 'Other administrator must not lock owner');
rejected(fn() => $model->quanLyTaiKhoan(3, 4, 'delete'), 'Other administrator must not delete owner');
$model->doiTrangThai(4, 0);
check((int)$model->timTheoId(4)['hoat_dong'] === 1, 'Legacy status update must not lock owner');
check($model->timTheoEmail('admin@vinhlong.local') !== null, 'Owner account must be retained');
$model->quanLyTaiKhoan(4, 3, 'toggle');
check((int)$model->timTheoId(3)['hoat_dong'] === 0, 'Owner can still manage another administrator');
$model->quanLyTaiKhoan(4, 3, 'toggle');
echo "PASS owner protection: lock/delete rejected, legacy update guarded, owner can manage administrators\n";
