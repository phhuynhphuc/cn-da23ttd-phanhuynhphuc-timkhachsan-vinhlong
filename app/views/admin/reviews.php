<?php require APP . '/views/admin/_layout_open.php'; ?>
<h2 class="fw-bold mb-4"><i class="bi bi-star me-2 text-warning"></i>Quản lý đánh giá</h2>
<div class="bg-white rounded-3 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr><th>Người dùng</th><th>Khách sạn</th><th>Điểm</th><th>Nội dung</th><th>Trạng thái</th><th>Thao tác</th></tr>
      </thead>
      <tbody>
        <?php foreach ($danhGia as $dg): ?>
        <tr>
          <td class="fw-semibold small"><?= e($dg['ho_ten']) ?></td>
          <td class="small"><?= e($dg['ten_ks']) ?></td>
          <td><span class="text-warning fw-bold"><?= str_repeat('★',(int)$dg['diem']) ?></span></td>
          <td class="small" style="max-width:280px"><?= e(mb_substr($dg['noi_dung'],0,120)) ?>...</td>
          <td>
            <?php $badges=['cho_duyet'=>['warning','Chờ duyệt'],'da_duyet'=>['success','Đã duyệt'],'an'=>['secondary','Đã ẩn']]; [$bc,$bl]=$badges[$dg['trang_thai']]??['secondary','?']; ?>
            <span class="badge bg-<?= $bc ?>-subtle text-<?= $bc ?> border border-<?= $bc ?>-subtle"><?= $bl ?></span>
          </td>
          <td>
            <div class="d-flex gap-1">
              <?php if ($dg['trang_thai'] !== 'da_duyet'): ?>
              <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_reviews"><?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$dg['id'] ?>">
                <input type="hidden" name="act" value="duyet">
                <button class="btn btn-sm btn-success" title="Duyệt"><i class="bi bi-check-lg"></i></button>
              </form>
              <?php endif; ?>
              <?php if ($dg['trang_thai'] !== 'an'): ?>
              <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_reviews"><?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$dg['id'] ?>">
                <input type="hidden" name="act" value="an">
                <button class="btn btn-sm btn-outline-secondary" title="Ẩn"><i class="bi bi-eye-slash"></i></button>
              </form>
              <?php endif; ?>
              <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_reviews" onsubmit="return confirm('Xóa đánh giá này?')"><?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$dg['id'] ?>">
                <input type="hidden" name="act" value="xoa">
                <button class="btn btn-sm btn-outline-danger" title="Xóa"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require APP . '/views/admin/_layout_close.php'; ?>
