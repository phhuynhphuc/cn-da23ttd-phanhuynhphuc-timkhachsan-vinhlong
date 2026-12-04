<?php $pageTitle = 'Xác minh số điện thoại'; require APP . '/views/layouts/header.php'; ?>
<div class="container">
  <div class="auth-card">
    <h3 class="fw-bold mb-3">Xác minh số điện thoại</h3>
    <?php $noticePage = 'recovery_phone'; require APP . '/views/auth/_recovery_notice.php'; ?>
    <?php if (!$account['so_dien_thoai']): ?>
      <form method="post" class="mb-4">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="send">
        <div class="mb-3">
          <label for="phone" class="form-label">Số di động Việt Nam</label>
          <input id="phone" name="phone" type="tel" class="form-control" autocomplete="tel" placeholder="09xxxxxxxx hoặc +849xxxxxxxx" maxlength="40" value="<?= e($phoneInput) ?>" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Mật khẩu hiện tại</label>
          <input id="password" name="password" type="password" class="form-control" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn-outline-primary w-100">Gửi mã SMS</button>
      </form>
      <?php if (!empty($_SESSION['phone_recovery'])): ?>
        <form method="post" class="border-top pt-3">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="verify">
          <div class="mb-3">
            <label for="code" class="form-label">Mã xác minh gồm 6 chữ số</label>
            <input id="code" name="code" class="form-control" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Xác minh số điện thoại</button>
        </form>
      <?php endif; ?>
    <?php else: ?>
      <p>Số <?= e($account['so_dien_thoai']) ?> đã được xác minh.</p>
    <?php endif; ?>
    <p class="text-center mt-3 mb-0"><a href="<?= e(app_url('/index.php?page=profile')) ?>">Quay lại tài khoản</a></p>
  </div>
</div>
<?php require APP . '/views/layouts/footer.php'; ?>
