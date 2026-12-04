<?php
declare(strict_types=1);
date_default_timezone_set('Asia/Ho_Chi_Minh');

define('ROOT', dirname(dirname(__DIR__)));
define('APP',  ROOT . '/app');
define('CFG',  ROOT . '/config');
define('DB',   ROOT . '/database');
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
define('BASE_URL', $scriptDir === '/' || $scriptDir === '.' ? '' : rtrim($scriptDir, '/'));

$config = require CFG . '/config.php';
if (is_file(CFG . '/local.php')) {
    $config = array_replace_recursive($config, require CFG . '/local.php');
}
define('APP_NAME', $config['app']['name'] ?? 'VinhLongStay');
require_once APP . '/core/RecommendationScoring.php';
require_once APP . '/core/PublicationValidator.php';
require_once APP . '/core/DestinationCatalog.php';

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
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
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
    $sessionToken = $_SESSION['csrf'] ?? '';
    if (!is_string($token) || !is_string($sessionToken) || $sessionToken === '' || $token === '' || !hash_equals($sessionToken, $token)) {
        http_response_code(419);
        exit('Phiên biểu mẫu không hợp lệ. Vui lòng tải lại trang.');
    }
}

function image_is_verified(array $hotel): bool {
    return ($hotel['hinh_chinh_trang_thai'] ?? '') === 'da_xac_minh'
        && trim((string)($hotel['hinh_chinh_nguon'] ?? '')) !== ''
        && trim((string)($hotel['hinh_chinh_quyen'] ?? '')) !== '';
}

function google_rating_is_verified(array $hotel): bool {
    $url = safe_web_url((string)($hotel['google_source_url'] ?? ''));
    $host = $url ? strtolower((string)parse_url($url, PHP_URL_HOST)) : '';
    $date = strtotime((string)($hotel['google_checked_at'] ?? ''));
    return (float)($hotel['google_rating'] ?? 0) >= 1
        && (float)$hotel['google_rating'] <= 5
        && (int)($hotel['google_review_count'] ?? 0) >= 1
        && in_array($host, ['google.com', 'www.google.com', 'google.com.vn', 'www.google.com.vn', 'maps.google.com'], true)
        && $date !== false && $date <= time();
}

function external_photo_link(string $name, string $address): string {
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(trim($name . ' ' . $address));
}

// Helper: input CSRF ẩn
function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

// Helper: redirect
function app_url(string $path = ''): string {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function redirect(string $url): void {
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
    $user = $_SESSION['user'] ?? null;
    if (!$user) return null;
    if (empty($user['id'])) {
        unset($_SESSION['user']);
        return null;
    }

    try {
        $currentUser = (new NguoiDungModel())->timTheoId((int)$user['id']);
    } catch (Throwable) {
        // Không thể xác minh tài khoản: hủy phiên để tránh tiếp tục dùng quyền cũ.
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        return null;
    }

    if (!$currentUser || !$currentUser['hoat_dong']) {
        unset($_SESSION['user']);
        session_destroy();
        return null;
    }
    if ((int)($user['phien_ban_xac_thuc'] ?? 0) !== (int)$currentUser['phien_ban_xac_thuc']) {
        unset($_SESSION['user'], $_SESSION['phone_recovery']);
        session_regenerate_id(true);
        return null;
    }
    $_SESSION['user']['vai_tro'] = $currentUser['vai_tro'];
    return $_SESSION['user'];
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

    // auth() đã kiểm tra trạng thái tài khoản và đồng bộ vai trò từ cơ sở dữ liệu.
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

// Tối ưu ảnh Unsplash hoặc trả URL đầy đủ cho đường dẫn ảnh cục bộ / ngoài
function optimized_image_url(string $url, int $width, int $height, int $quality = 78): string {
    if (empty($url)) return '';
    if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://') && !str_starts_with($url, '//')) {
        return app_url($url);
    }
    $parts = parse_url($url);
    if (!is_array($parts) || strcasecmp($parts['host'] ?? '', 'images.unsplash.com') !== 0) {
        return $url;
    }

    parse_str($parts['query'] ?? '', $query);
    $query['auto'] = 'format';
    $query['fit'] = 'crop';
    $query['w'] = max(1, min($width, 2400));
    $query['h'] = max(1, min($height, 1600));
    $query['q'] = max(40, min($quality, 90));

    $scheme = isset($parts['scheme']) ? $parts['scheme'] . '://' : '//';
    $host = $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');
    $path = $parts['path'] ?? '';
    $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

    return $scheme . $host . $path . '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986) . $fragment;
}

// Validate URL website ngoài
function safe_web_url(string $url): ?string {
    if ($url === '') return null;
    $parts = parse_url($url);
    $scheme = strtolower((string)($parts['scheme'] ?? ''));
    return filter_var($url, FILTER_VALIDATE_URL)
        && in_array($scheme, ['http', 'https'], true)
        && !empty($parts['host'])
        && !preg_match('/[\s\x00-\x1F\x7F]/', $url)
            ? $url
            : null;
}

// Validate tọa độ
function valid_coord(?float $v, float $min, float $max): ?float {
    if ($v === null) return null;
    return ($v >= $min && $v <= $max) ? $v : null;
}
