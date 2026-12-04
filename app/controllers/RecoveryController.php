<?php
declare(strict_types=1);

require_once APP . '/core/RecoveryCode.php';

class RecoveryController
{
    public function forgotPassword(): void
    {
        if (auth()) redirect('/index.php');
        header('Cache-Control: no-store');

        $request = $_SESSION['password_recovery_request'] ?? $_SESSION['password_recovery'] ?? null;
        if (($request['expires'] ?? 0) <= time()) {
            unset($_SESSION['password_recovery_request'], $_SESSION['password_recovery']);
            $request = null;
        }
        $verified = $_SESSION['password_recovery_verified'] ?? null;
        if (($verified['expires'] ?? 0) <= time()) {
            unset($_SESSION['password_recovery_verified']);
            $verified = null;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $action = $this->input('action');
            if ($action === 'restart') {
                unset($_SESSION['password_recovery_request'], $_SESSION['password_recovery'], $_SESSION['password_recovery_verified']);
                redirect('/index.php?page=forgot_password');
            }
            if ($action === 'send' || $action === 'resend') {
                $channel = $action === 'resend' ? ($request['channel'] ?? '') : $this->input('channel');
                $input = $action === 'resend' ? ($request['contact'] ?? '') : trim($this->input('contact'));
                $contact = match ($channel) {
                    'email' => strlen($input) <= 255 && filter_var($input, FILTER_VALIDATE_EMAIL)
                        ? mb_strtolower($input) : null,
                    'sms' => strlen($input) <= 40 ? RecoveryCode::vietnamesePhone($input) : null,
                    default => null,
                };
                if ($contact === null) {
                    $this->finish('forgot_password', 'danger', 'Vui lòng nhập email hoặc số di động Việt Nam hợp lệ theo kênh đã chọn.');
                }

                if (!RecoveryCode::isConfigured($channel)) {
                    $this->finish('forgot_password', 'danger', $channel === 'email'
                        ? 'Máy chủ chưa cấu hình gửi mã qua email.'
                        : 'Máy chủ chưa cấu hình gửi mã qua SMS.');
                }

                unset($_SESSION['password_recovery_verified']);
                $model = new NguoiDungModel();
                $account = $channel === 'email' ? $model->timTheoEmail($contact) : $model->timTheoDienThoai($contact);
                if (empty($account['hoat_dong']) || !empty($account['tai_khoan_mau'])) $account = null;
                $deliveryContact = $account[$channel === 'email' ? 'email' : 'so_dien_thoai'] ?? $contact;
                if (RecoveryCode::reserve($channel, $deliveryContact, $account ? (int)$account['id'] : null)) {
                    RecoveryCode::issue('password_recovery', $channel, $deliveryContact, $account);
                } elseif (($_SESSION['password_recovery']['contact'] ?? null) !== $deliveryContact) {
                    unset($_SESSION['password_recovery']);
                }
                $_SESSION['password_recovery_request'] = ['channel' => $channel, 'contact' => $contact, 'expires' => time() + 600];
                $this->finish('forgot_password', 'info', 'Nếu thông tin khớp với tài khoản đủ điều kiện, bạn sẽ nhận được mã xác minh. Hãy kiểm tra hộp thư đến, thư rác hoặc tin nhắn.');
            }

            if ($action === 'verify') {
                $challenge = $request ? RecoveryCode::consume('password_recovery', trim($this->input('code'))) : null;
                if (!$challenge || !$challenge['id']) {
                    $this->finish('forgot_password', 'danger', 'Mã không hợp lệ hoặc đã hết hiệu lực. Hãy kiểm tra mã hoặc yêu cầu mã mới.');
                }
                unset($_SESSION['password_recovery_request']);
                if (!session_regenerate_id(true)) {
                    $this->finish('forgot_password', 'danger', 'Không thể mở phiên đặt lại mật khẩu. Hãy yêu cầu mã mới.');
                }
                unset($_SESSION['csrf'], $challenge['hash'], $challenge['attempts']);
                $_SESSION['password_recovery_verified'] = $challenge;
                $this->finish('forgot_password', 'success', 'Đã xác minh mã. Hãy nhập mật khẩu mới.');
            }

            if ($action !== 'reset' || !$verified) {
                $this->finish('forgot_password', 'danger', 'Hãy xác minh mã trước khi đặt lại mật khẩu.');
            }

            $password = $this->input('password');
            if (mb_strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")
                || $password !== $this->input('confirm')) {
                $this->finish('forgot_password', 'danger', 'Mật khẩu cần ít nhất 8 ký tự, tối đa 72 byte và phải khớp với mật khẩu xác nhận.');
            }

            $model = new NguoiDungModel();
            $updated = $model->datLaiMatKhau(
                $verified['id'], $verified['version'], $verified['channel'], $verified['contact'], $password
            );
            unset($_SESSION['password_recovery_verified']);
            if ($updated) {
                session_regenerate_id(true);
                unset($_SESSION['login_attempts']);
                flash('success', 'Đã đặt lại mật khẩu. Bạn có thể đăng nhập bằng mật khẩu mới.');
                redirect('/index.php?page=login');
            }
            $this->finish('forgot_password', 'danger', 'Phiên đặt lại mật khẩu đã hết hiệu lực. Hãy yêu cầu mã mới.');
        }

        require APP . '/views/auth/forgot_password.php';
    }

    public function recoveryPhone(): void
    {
        require_login();
        $user = auth();
        $model = new NguoiDungModel();
        $account = $model->timTheoEmail($user['email']);
        if (!$account || (int)$account['id'] !== (int)$user['id']
            || !$account['hoat_dong'] || !empty($account['tai_khoan_mau'])) {
            redirect('/index.php?page=profile');
        }
        header('Cache-Control: no-store');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            if ($account['so_dien_thoai'] !== null) redirect('/index.php?page=profile');

            if ($this->input('action') === 'send') {
                $input = $this->input('phone');
                $phone = strlen($input) <= 40 ? RecoveryCode::vietnamesePhone($input) : null;
                $password = $this->input('password');
                if ($phone === null) {
                    $this->finish('recovery_phone', 'danger', 'Vui lòng nhập số di động Việt Nam hợp lệ.');
                }
                if (!RecoveryCode::reservePhonePasswordCheck((int)$account['id'])) {
                    $this->finish('recovery_phone', 'info', 'Vui lòng đợi 15 giây trước khi thử lại.');
                }
                if (!password_verify($password, $account['mat_khau'])) {
                    $this->finish('recovery_phone', 'danger', 'Mật khẩu hiện tại không đúng.');
                }
                if (!RecoveryCode::isConfigured('sms')) {
                    $this->finish('recovery_phone', 'danger', 'Máy chủ chưa cấu hình gửi mã qua SMS.');
                }
                if (!RecoveryCode::reserve('sms', $phone, (int)$account['id'])) {
                    $this->finish('recovery_phone', 'info', 'Vui lòng đợi ít nhất một phút trước khi yêu cầu mã khác.');
                }
                if (!RecoveryCode::issue('phone_recovery', 'sms', $phone, $account)) {
                    $this->finish('recovery_phone', 'danger', 'Chưa gửi được SMS. Vui lòng thử lại sau.');
                }
                $this->finish('recovery_phone', 'info', 'Đã gửi mã xác minh qua SMS. Mã có hiệu lực trong 10 phút.');
            }

            $challenge = RecoveryCode::consume('phone_recovery', trim($this->input('code')));
            if (!$challenge || $challenge['id'] !== (int)$account['id']
                || !$model->luuDienThoai($challenge['id'], $challenge['version'], $challenge['contact'])) {
                $this->finish('recovery_phone', 'danger', 'Không thể xác minh. Hãy kiểm tra mã hoặc dùng số điện thoại khác nếu số này đã được liên kết.');
            }
            unset($_SESSION['registration_phone']);
            $this->finish('profile', 'success', 'Đã xác minh số điện thoại khôi phục.');
        }

        $registrationPhone = $_SESSION['registration_phone'] ?? null;
        $phoneInput = ($registrationPhone['id'] ?? null) === (int)$account['id']
            ? $registrationPhone['number'] : '';
        require APP . '/views/auth/recovery_phone.php';
    }

    private function input(string $name): string
    {
        return is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
    }

    private function finish(string $page, string $type, string $message): void
    {
        $_SESSION['recovery_notice'] = ['page' => $page, 'type' => $type, 'message' => $message];
        redirect('/index.php?page=' . $page);
    }
}
