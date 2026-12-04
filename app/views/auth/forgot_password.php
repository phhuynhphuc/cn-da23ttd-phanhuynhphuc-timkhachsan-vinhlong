<?php $pageTitle = 'Quên mật khẩu'; require APP . '/views/layouts/header.php'; ?>
<div class="container">
  <div class="auth-card">
    <h3 class="fw-bold mb-3"><?= $verified ? 'Đặt lại mật khẩu' : ($request ? 'Xác minh mã' : 'Quên mật khẩu') ?></h3>
    <?php $noticePage = 'forgot_password'; require APP . '/views/auth/_recovery_notice.php'; ?>
    <?php if ($verified): ?>
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="reset">
        <div class="mb-3">
          <label for="password" class="form-label">Mật khẩu mới</label>
          <input id="password" name="password" type="password" class="form-control" autocomplete="new-password" minlength="8" maxlength="72" required autofocus>
        </div>
        <div class="mb-3">
          <label for="confirm" class="form-label">Nhập lại mật khẩu mới</label>
          <input id="confirm" name="confirm" type="password" class="form-control" autocomplete="new-password" minlength="8" maxlength="72" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Đặt lại mật khẩu</button>
      </form>
    <?php elseif ($request): ?>
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="verify">
        <div class="mb-3">
          <label for="code" class="form-label">Mã xác minh gồm 6 chữ số</label>
          <input id="code" name="code" class="form-control" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus>
        </div>
        <button type="submit" class="btn btn-primary w-100">Xác minh mã</button>
      </form>
    <?php else: ?>
      <p class="text-muted">Nhập email đã đăng ký hoặc số điện thoại đã xác minh trong hồ sơ. VinhLongStay sẽ gửi mã gồm 6 chữ số để bạn đặt mật khẩu mới.</p>
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="send">
        <div class="mb-3">
          <label for="channel" class="form-label">Kênh nhận mã</label>
          <select id="channel" name="channel" class="form-select">
            <option value="email">Email (bao gồm Gmail)</option>
            <option value="sms">Tin nhắn SMS</option>
          </select>
          <div class="form-text">Nếu chưa liên kết và xác minh số điện thoại, hãy chọn Email.</div>
        </div>
        <div class="mb-3">
          <label for="contact" class="form-label">Email đăng ký hoặc số điện thoại đã xác minh</label>
          <input id="contact" name="contact" class="form-control" maxlength="255" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Gửi mã xác minh</button>
      </form>
    <?php endif; ?>
    <?php if ($verified || $request): ?>
      <form method="post" class="d-flex flex-wrap justify-content-center gap-2 mt-3">
        <?= csrf_field() ?>
        <?php if ($request): ?>
          <button type="submit" name="action" value="resend" class="btn btn-sm btn-outline-primary">Gửi lại mã</button>
        <?php endif; ?>
        <button type="submit" name="action" value="restart" class="btn btn-sm btn-outline-secondary"><?= $verified ? 'Bắt đầu lại' : 'Dùng email hoặc số khác' ?></button>
      </form>
    <?php endif; ?>
    <p class="text-center mt-3 mb-0"><a href="<?= e(app_url('/index.php?page=login')) ?>">Quay lại đăng nhập</a></p>
  </div>
</div>
<?php require APP . '/views/layouts/footer.php'; ?>
