<?php require APP . '/views/admin/_layout_open.php'; ?>
<section class="bg-white rounded-3 shadow-sm p-3 p-md-4 mb-4">
  <h3 class="h5 fw-bold">Thêm quản trị viên</h3>
  <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_users" class="row g-3">
    <?= csrf_field() ?><input type="hidden" name="action" value="create_admin">
    <div class="col-md-4"><label class="form-label" for="admin-name">Họ tên</label><input class="form-control" id="admin-name" name="ho_ten" required></div>
    <div class="col-md-4"><label class="form-label" for="admin-email">Email</label><input class="form-control" id="admin-email" name="email" type="email" required></div>
    <div class="col-md-4"><label class="form-label" for="admin-password">Mật khẩu</label><input class="form-control" id="admin-password" name="mat_khau" type="password" minlength="8" autocomplete="new-password" required></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Tạo tài khoản quản trị</button></div>
  </form>
</section>
<h2 class="fw-bold mb-4"><i class="bi bi-people me-2 text-success"></i>Quản lý người dùng</h2>
<div class="bg-white rounded-3 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr><th>#</th><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Trạng thái</th><th>Ngày đăng ký</th><th>Thao tác</th></tr>
      </thead>
      <tbody>
        <?php foreach ($nguoiDung as $nd): ?>
        <tr>
          <td class="text-muted small"><?= (int)$nd['id'] ?></td>
          <td class="fw-semibold"><?= e($nd['ho_ten']) ?></td>
          <td class="small text-muted"><?= e($nd['email']) ?></td>
          <td><?= $nd['vai_tro']==='admin' ? '<span class="badge bg-danger">Admin</span>' : '<span class="badge bg-primary-subtle text-primary border border-primary-subtle">User</span>' ?></td>
          <td><?= $nd['hoat_dong'] ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Hoạt động</span>' : '<span class="badge bg-secondary">Đã khóa</span>' ?></td>
          <td class="small text-muted"><?= date('d/m/Y', strtotime($nd['created_at'])) ?></td>
          <td>
            <?php if (NguoiDungModel::laQuanTriGoc($nd)): ?>
              <span class="text-muted small">Quản trị viên gốc</span>
            <?php elseif ((int)$nd['id'] !== (int)auth()['id']): ?>
            <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_users"><?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$nd['id'] ?>">
              <input type="hidden" name="hoat_dong" value="<?= (int)$nd['hoat_dong'] ?>">
              <button class="btn btn-sm <?= $nd['hoat_dong'] ? 'btn-outline-danger':'btn-outline-success' ?>">
                <?= $nd['hoat_dong'] ? 'Khóa':'Mở khóa' ?>
              </button>
            </form>
            <details class="mt-2">
              <summary class="btn btn-sm btn-outline-danger">Xóa tài khoản</summary>
              <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_users" class="mt-2">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$nd['id'] ?>">
                <p class="small mb-2">Xóa tài khoản <?= e($nd['email']) ?> sẽ thu hồi phiên đăng nhập và gỡ thông tin tài khoản. Đặt phòng, đánh giá và lịch sử vẫn được giữ lại. Không thể khôi phục tài khoản bằng nút mở khóa.</p>
                <label class="small d-block mb-2"><input type="checkbox" name="confirm_delete" value="1" required> Tôi xác nhận xóa tài khoản này.</label>
                <button type="submit" class="btn btn-sm btn-danger">Xác nhận xóa tài khoản</button>
              </form>
            </details>
            <?php else: ?>
              <span class="text-muted small">Bạn</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require APP . '/views/admin/_layout_close.php'; ?>
