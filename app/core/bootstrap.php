<?php
declare(strict_types=1);

define('ROOT', dirname(dirname(__DIR__)));
define('APP',  ROOT . '/app');
define('CFG',  ROOT . '/config');
define('DB',   ROOT . '/database');
$scriptDir = str_replace('\\\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
define('BASE_URL', $scriptDir === '/' || $scriptDir === '.' ? '' : rtrim($scriptDir, '/'));

$config = require CFG . '/config.php';

// Kết nối PDO
function pdo(): PDO {
    static $pdo;
    if ($pdo) return $pdo;
    global $config;
    $c = $config['db'];
    $dsn = "mysql:host={$c['host']};dbname={$c['name']};charset={$c['charset']}";
    $pdo = new PDO($dsn, $c['user'], $c['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    return $pdo;
}

// Session an toàn
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 7200,
        'path'     => '/',
        'samesite' => 'Lax',
        'httponly' => true,
    ]);
    session_start();
}

// Helper: escape HTML
function e(mixed $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Helper: CSRF token
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Helper: kiểm tra CSRF
function csrf_check(): void {
    $token = $_POST['_csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('Phiên biểu mẫu không hợp lệ. Vui lòng tải lại trang.');
    }
}

// Helper: input CSRF ẩn
function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

// Helper: redirect
function app_url(string $path = ''): string {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function redirect(string $url): never {
    if (str_starts_with($url, '/')) {
        $url = app_url($url);
    }
    header('Location: ' . $url);
    exit;
}

// Helper: flash message
function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $v = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $v;
}

// Người dùng đăng nhập
function auth(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!auth()) redirect('/index.php?page=login');
}

function require_admin(): void {
    $u = auth();
    if (!$u || $u['vai_tro'] !== 'admin') {
        http_response_code(403);
        require APP . '/views/errors/403.php';
        exit;
    }
}

// Tạo slug từ tiếng Việt
function make_slug(string $text): string {
    $text = mb_strtolower($text, 'UTF-8');
    $map  = ['à'=>'a','á'=>'a','ả'=>'a','ã'=>'a','ạ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ẳ'=>'a','ẵ'=>'a','ặ'=>'a','â'=>'a','ầ'=>'a','ấ'=>'a','ẩ'=>'a','ẫ'=>'a','ậ'=>'a','đ'=>'d','è'=>'e','é'=>'e','ẻ'=>'e','ẽ'=>'e','ẹ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ể'=>'e','ễ'=>'e','ệ'=>'e','ì'=>'i','í'=>'i','ỉ'=>'i','ĩ'=>'i','ị'=>'i','ò'=>'o','ó'=>'o','ỏ'=>'o','õ'=>'o','ọ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ổ'=>'o','ỗ'=>'o','ộ'=>'o','ơ'=>'o','ờ'=>'o','ớ'=>'o','ở'=>'o','ỡ'=>'o','ợ'=>'o','ù'=>'u','ú'=>'u','ủ'=>'u','ũ'=>'u','ụ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ử'=>'u','ữ'=>'u','ự'=>'u','ỳ'=>'y','ý'=>'y','ỷ'=>'y','ỹ'=>'y','ỵ'=>'y'];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', trim($text));
    return $text;
}

// Format tiền Việt
function vnd(int $amount): string {
    return number_format($amount, 0, ',', '.') . ' đ';
}

// Validate tọa độ
function valid_coord(?float $v, float $min, float $max): ?float {
    if ($v === null) return null;
    return ($v >= $min && $v <= $max) ? $v : null;
}
