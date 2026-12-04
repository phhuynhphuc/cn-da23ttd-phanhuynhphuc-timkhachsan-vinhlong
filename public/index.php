<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/core/bootstrap.php';

// --- Models ---
require_once APP . '/models/KhachSanModel.php';
require_once APP . '/models/DanhGiaModel.php';
require_once APP . '/models/NguoiDungModel.php';

// --- Routing ---
$requestedPage = $_GET['page'] ?? 'home';
if (!is_string($requestedPage)) {
    http_response_code(400);
    exit('Tham số trang không hợp lệ.');
}
$page = trim($requestedPage);
$page = preg_replace('/[^a-z0-9_]/', '', strtolower($page));

$routes = [
    'home'           => 'HomeController',
    'explore'        => 'HomeController',
    'search'         => 'SearchController',
    'hotel'          => 'HotelController',
    'stay_chat'      => 'StayChatController',
    'login'          => 'AuthController',
    'forgot_password' => 'RecoveryController',
    'recovery_phone'  => 'RecoveryController',
    'register'       => 'AuthController',
    'logout'         => 'AuthController',
    'profile'        => 'AuthController',
    'review'         => 'ReviewController',
    'admin'          => 'AdminController',
    'admin_hotel'    => 'AdminController',
    'admin_users'    => 'AdminController',
    'admin_reviews'  => 'AdminController',
];

if (!isset($routes[$page])) {
    http_response_code(404);
    require APP . '/views/errors/404.php';
    exit;
}

$controllerName = $routes[$page];
require_once APP . "/controllers/{$controllerName}.php";

$ctrl = new $controllerName();
$action = match($page) {
    'explore'       => 'explore',
    'login'         => 'login',
    'forgot_password' => 'forgotPassword',
    'recovery_phone'  => 'recoveryPhone',
    'register'      => 'register',
    'logout'        => 'logout',
    'profile'       => 'profile',
    'hotel'         => 'detail',
    'search'        => 'index',
    'review'        => 'store',
    'admin_hotel'   => 'hotels',
    'admin_users'   => 'users',
    'admin_reviews' => 'reviews',
    default         => 'index',
};

$ctrl->$action();
