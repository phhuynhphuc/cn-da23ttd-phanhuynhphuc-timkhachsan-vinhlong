<?php
declare(strict_types=1);

class AuthController
{
    public function login(): void {
        if (auth()) redirect('/index.php');
        $error = null;
        $emailInput = '';

        $now = time();
        $attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'last_time' => 0];
        if ($attempts['count'] >= 5 && ($now - $attempts['last_time']) < 300) {
            $lockout = ceil((300 - ($now - $attempts['last_time'])) / 60);
            $error = "Quá nhiều lần đăng nhập không thành công. Vui lòng thử lại sau {$lockout} phút.";
            require APP . '/views/auth/login.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
            $emailInput = $email;
            $pass  = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $model = new NguoiDungModel();
            $user  = $model->timDangNhap($email);

            $passwordValid = $user && password_verify($pass, $user['mat_khau']);
            if ($passwordValid && $user['hoat_dong']) {
                session_regenerate_id(true);
                unset(
                    $_SESSION['login_attempts'], $_SESSION['password_recovery'], $_SESSION['phone_recovery'],
                    $_SESSION['password_recovery_request'], $_SESSION['password_recovery_verified']
                );
                $_SESSION['user'] = [
                    'id'      => $user['id'],
                    'ho_ten'  => $user['ho_ten'],
                    'email'   => $user['email'],
                    'vai_tro' => $user['vai_tro'],
                    'phien_ban_xac_thuc' => (int)$user['phien_ban_xac_thuc'],
                ];
                $registrationPhone = $_SESSION['registration_phone'] ?? null;
                if ($registrationPhone
                    && $registrationPhone['id'] === (int)$user['id']
                    && $user['so_dien_thoai'] === null) {
                    redirect('/index.php?page=recovery_phone');
                }
                unset($_SESSION['registration_phone']);
                redirect('/index.php');
            }
            $attempts['count'] = ($now - $attempts['last_time'] > 300) ? 1 : $attempts['count'] + 1;
            $attempts['last_time'] = $now;
            $_SESSION['login_attempts'] = $attempts;
            $error = 'Email hoặc mật khẩu không đúng.';
            if ($passwordValid && !$user['hoat_dong']) {
                $error = 'Tài khoản của bạn đã bị khóa';
            }
        }

        require APP . '/views/auth/login.php';
    }

    public function register(): void {
        if (auth()) redirect('/index.php');
        require_once APP . '/core/RecoveryCode.php';
        $error = null;
        $hoTen = $email = $phoneInput = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $hoTen   = is_string($_POST['ho_ten'] ?? null) ? trim($_POST['ho_ten']) : '';
            $email   = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
            $phoneInput = is_string($_POST['phone'] ?? null) ? trim($_POST['phone']) : '';
            $phone = strlen($phoneInput) <= 40 ? RecoveryCode::vietnamesePhone($phoneInput) : null;
            $pass    = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $confirm = is_string($_POST['confirm'] ?? null) ? $_POST['confirm'] : '';

            if (!$hoTen || mb_strlen($hoTen) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255 || mb_strlen($pass) < 8 || strlen($pass) > 72 || str_contains($pass, "\0")) {
                $error = 'Vui lòng điền đầy đủ thông tin. Mật khẩu tối thiểu 8 ký tự.';
            } elseif ($pass !== $confirm) {
                $error = 'Mật khẩu xác nhận không khớp.';
            } elseif ($phoneInput !== '' && $phone === null) {
                $error = 'Vui lòng nhập số di động Việt Nam hợp lệ hoặc để trống.';
            } else {
                $model = new NguoiDungModel();
                if ($model->timTheoEmail($email)) {
                    $error = 'Email này đã được đăng ký.';
                } else {
                    $id = $model->dangKy($hoTen, $email, $pass);
                    unset($_SESSION['registration_phone']);
                    if ($phone !== null) {
                        $_SESSION['registration_phone'] = ['id' => $id, 'number' => $phone];
                    }
                    flash('success', $phone === null
                        ? 'Đăng ký thành công! Vui lòng đăng nhập.'
                        : 'Đăng ký thành công! Hãy đăng nhập để xác minh số điện thoại.');
                    redirect('/index.php?page=login');
                }
            }
        }

        require APP . '/views/auth/register.php';
    }

    public function logout(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/index.php');
        }
        csrf_check();
        $_SESSION = [];
        session_destroy();
        redirect('/index.php');
    }

    public function profile(): void {
        require_login();
        $user = auth();
        $account = (new NguoiDungModel())->timTheoId((int)$user['id']);
        $dgModel = new DanhGiaModel();
        $myReviews = $dgModel->layTheoNguoiDung((int)$user['id']);
        require APP . '/views/auth/profile.php';
    }
}
