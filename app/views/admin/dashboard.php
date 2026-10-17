<?php require APP . '/views/admin/_layout_open.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h2 class="fw-bold mb-0">Tổng quan</h2>
    <p class="text-muted small mb-0">Quản trị hệ thống khách sạn Vĩnh Long</p>
  </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
  <div class="col-sm-4">
    <div class="bg-white rounded-3 shadow-sm p-4 d-flex align-items-center gap-3">
      <div class="bg-primary bg-opacity-10 rounded-3 p-3">
        <i class="bi bi-building text-primary fs-3"></i>
      </div>
      <div>
        <div class="fw-bold fs-3"><?= $stats['khach_san'] ?></div>
        <div class="text-muted small">Cơ sở lưu trú</div>
      </div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="bg-white rounded-3 shadow-sm p-4 d-flex align-items-center gap-3">
      <div class="bg-warning bg-opacity-10 rounded-3 p-3">
        <i class="bi bi-star text-warning fs-3"></i>
      </div>
      <div>
        <div class="fw-bold fs-3"><?= $stats['danh_gia_cho'] ?></div>
        <div class="text-muted small">Đánh giá chờ duyệt</div>
      </div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="bg-white rounded-3 shadow-sm p-4 d-flex align-items-center gap-3">
      <div class="bg-success bg-opacity-10 rounded-3 p-3">
        <i class="bi bi-people text-success fs-3"></i>
      </div>
      <div>
        <div class="fw-bold fs-3"><?= $stats['nguoi_dung'] ?></div>
        <div class="text-muted small">Người dùng</div>
      </div>
    </div>
  </div>
</div>

<!-- Danh sách khách sạn mới nhất -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Cơ sở lưu trú gần đây</h5>
    <a href="<?= e(BASE_URL) ?>/index.php?page=admin_hotel" class="btn btn-sm btn-outline-primary">Quản lý tất cả</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr><th>Tên</th><th>Khu vực</th><th>Giá từ</th><th>Trạng thái</th></tr>
      </thead>
      <tbody>
        <?php foreach ($khachSan as $ks): ?>
        <tr>
          <td><a href="<?= e(BASE_URL) ?>/index.php?page=hotel&id=<?= (int)$ks['id'] ?>" target="_blank" class="fw-semibold text-decoration-none"><?= e($ks['ten']) ?></a></td>
          <td><?= e($ks['ten_khu_vuc']) ?></td>
          <td><?= vnd((int)$ks['gia_tu']) ?></td>
          <td><?= $ks['hien_thi'] ? '<span class="badge bg-success">Hiển thị</span>' : '<span class="badge bg-secondary">Ẩn</span>' ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Đánh giá chờ duyệt -->
<?php if ($danhGia): ?>
<div class="bg-white rounded-3 shadow-sm p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Đánh giá chờ duyệt</h5>
    <a href="<?= e(BASE_URL) ?>/index.php?page=admin_reviews" class="btn btn-sm btn-outline-warning">Xem tất cả</a>
  </div>
  <?php foreach (array_slice($danhGia, 0, 5) as $dg): ?>
  <div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-start gap-3">
    <div>
      <div class="small fw-semibold"><?= e($dg['ho_ten']) ?> → <em><?= e($dg['ten_ks']) ?></em></div>
      <div class="stars small"><?= str_repeat('★', (int)$dg['diem']) ?></div>
      <p class="small mb-0 text-muted"><?= e(mb_substr($dg['noi_dung'], 0, 100)) ?>...</p>
    </div>
    <div class="d-flex gap-1 flex-shrink-0">
      <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_reviews"><?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$dg['id'] ?>">
        <input type="hidden" name="act" value="duyet">
        <button class="btn btn-sm btn-success"><i class="bi bi-check"></i></button>
      </form>
      <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_reviews"><?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$dg['id'] ?>">
        <input type="hidden" name="act" value="an">
        <button class="btn btn-sm btn-secondary"><i class="bi bi-eye-slash"></i></button>
      </form>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require APP . '/views/admin/_layout_close.php'; ?>
