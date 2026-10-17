<?php require APP . '/views/admin/_layout_open.php'; ?>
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
            <?php if ((int)$nd['id'] !== (int)auth()['id']): ?>
            <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_users"><?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$nd['id'] ?>">
              <input type="hidden" name="hoat_dong" value="<?= (int)$nd['hoat_dong'] ?>">
              <button class="btn btn-sm <?= $nd['hoat_dong'] ? 'btn-outline-danger':'btn-outline-success' ?>">
                <?= $nd['hoat_dong'] ? 'Khóa':'Mở khóa' ?>
              </button>
            </form>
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
