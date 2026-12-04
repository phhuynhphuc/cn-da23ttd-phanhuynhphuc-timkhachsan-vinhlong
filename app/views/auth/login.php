<?php $pageTitle = 'Đăng nhập'; require APP . '/views/layouts/header.php'; ?>
<div class="container">
  <div class="auth-card">
    <div class="text-center mb-4">
      <i class="bi bi-building text-primary" style="font-size:2.5rem"></i>
      <h3 class="fw-bold mt-2">Đăng nhập</h3>
      <p class="text-muted small">Chào mừng bạn trở lại <?= e(APP_NAME) ?></p>
    </div>
    <?php if ($error): ?>
      <div class="alert alert-danger small"><i class="bi bi-exclamation-circle me-1"></i><?= e($error) ?></div>
    <?php endif; ?>
    <?php if ($m = flash('success')): ?>
      <div class="alert alert-success small"><?= e($m) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=login">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label fw-semibold">Tên đăng nhập hoặc email</label>
        <input type="text" name="email" class="form-control" required autofocus autocomplete="username" placeholder="Nhập tên đăng nhập hoặc email" value="<?= e($emailInput ?? '') ?>">
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Mật khẩu</label>
        <input type="password" name="password" class="form-control" required placeholder="Nhập mật khẩu">
      </div>
      <div class="text-end mb-3">
        <a href="<?= e(app_url('/index.php?page=forgot_password')) ?>">Quên mật khẩu?</a>
      </div>
      <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
        <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập
      </button>
    </form>
    <p class="text-center text-muted small mt-4 mb-0">
      Chưa có tài khoản? <a href="<?= e(BASE_URL) ?>/index.php?page=register" class="fw-semibold">Đăng ký ngay</a>
    </p>
  </div>
</div>
<?php require APP . '/views/layouts/footer.php'; ?>
