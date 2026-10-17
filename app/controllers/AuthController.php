<?php
declare(strict_types=1);

class AuthController
{
    public function login(): void {
        if (auth()) redirect('/index.php');
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';
            $model = new NguoiDungModel();
            $user  = $model->timTheoEmail($email);

            if ($user && $user['hoat_dong'] && password_verify($pass, $user['mat_khau'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'      => $user['id'],
                    'ho_ten'  => $user['ho_ten'],
                    'email'   => $user['email'],
                    'vai_tro' => $user['vai_tro'],
                ];
                redirect('/index.php');
            }
            $error = 'Email hoặc mật khẩu không đúng.';
        }

        require APP . '/views/auth/login.php';
    }

    public function register(): void {
        if (auth()) redirect('/index.php');
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $hoTen   = trim($_POST['ho_ten'] ?? '');
            $email   = trim($_POST['email'] ?? '');
            $pass    = $_POST['password'] ?? '';
            $confirm = $_POST['confirm'] ?? '';

            if (!$hoTen || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
                $error = 'Vui lòng điền đầy đủ thông tin. Mật khẩu tối thiểu 8 ký tự.';
            } elseif ($pass !== $confirm) {
                $error = 'Mật khẩu xác nhận không khớp.';
            } else {
                $model = new NguoiDungModel();
                if ($model->timTheoEmail($email)) {
                    $error = 'Email này đã được đăng ký.';
                } else {
                    $model->dangKy($hoTen, $email, $pass);
                    flash('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
                    redirect('/index.php?page=login');
                }
            }
        }

        require APP . '/views/auth/register.php';
    }

    public function logout(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
        }
        $_SESSION = [];
        session_destroy();
        redirect('/index.php');
    }
}
