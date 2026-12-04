<?php $pageTitle = 'Đăng ký'; require APP . '/views/layouts/header.php'; ?>
<div class="container">
  <div class="auth-card">
    <div class="text-center mb-4">
      <i class="bi bi-person-plus text-primary" style="font-size:2.5rem"></i>
      <h3 class="fw-bold mt-2">Tạo tài khoản</h3>
      <p class="text-muted small">Đăng ký để gửi đánh giá khách sạn</p>
    </div>
    <?php if ($error): ?>
      <div class="alert alert-danger small"><i class="bi bi-exclamation-circle me-1"></i><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=register">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label fw-semibold">Họ và tên</label>
        <input type="text" name="ho_ten" class="form-control" required autofocus placeholder="Nguyễn Văn A" value="<?= e($hoTen) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" required placeholder="email@example.com" value="<?= e($email) ?>">
      </div>
      <div class="mb-3">
        <label for="register-phone" class="form-label fw-semibold">Số điện thoại <small class="text-muted">(tùy chọn)</small></label>
        <input id="register-phone" type="tel" name="phone" class="form-control" autocomplete="tel" maxlength="40" placeholder="0123456789" value="<?= e($phoneInput) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Mật khẩu <small class="text-muted">(tối thiểu 8 ký tự)</small></label>
        <input type="password" name="password" class="form-control" required minlength="8" placeholder="Nhập mật khẩu">
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Xác nhận mật khẩu</label>
        <input type="password" name="confirm" class="form-control" required placeholder="Nhập lại mật khẩu">
      </div>
      <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
        <i class="bi bi-person-check me-1"></i>Đăng ký
      </button>
    </form>
    <p class="text-center text-muted small mt-4 mb-0">
      Đã có tài khoản? <a href="<?= e(BASE_URL) ?>/index.php?page=login" class="fw-semibold">Đăng nhập</a>
    </p>
  </div>
</div>
<?php require APP . '/views/layouts/footer.php'; ?>
