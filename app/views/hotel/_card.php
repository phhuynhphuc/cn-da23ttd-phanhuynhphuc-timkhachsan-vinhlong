<?php
/* Card khách sạn dùng chung, biến: $ks */
$score = round((float)($ks['diem_tb'] ?? 0), 1);
$stars = '';
for ($i = 1; $i <= 5; $i++) {
    $stars .= $i <= $score ? '<span class="text-warning">★</span>' : '<span class="text-muted">☆</span>';
}
?>
<div class="col-md-6 col-xl-4">
  <div class="hotel-card">
    <div class="img-wrap">
      <img src="<?= e($ks['hinh_chinh'] ?: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800') ?>"
           alt="<?= e($ks['ten']) ?>" loading="lazy">
      <span class="badge-type"><?= e($ks['ten_loai_hinh']) ?></span>
      <?php if ($ks['so_sao'] > 0): ?>
        <span class="badge-star"><?= str_repeat('★', (int)$ks['so_sao']) ?></span>
      <?php endif; ?>
    </div>
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-start mb-1">
        <span class="area-badge"><?= e($ks['ten_khu_vuc']) ?></span>
      </div>
      <a href="<?= e(BASE_URL) ?>/index.php?page=hotel&id=<?= (int)$ks['id'] ?>" class="hotel-name d-block mt-1">
        <?= e($ks['ten']) ?>
      </a>
      <p class="location mt-1"><i class="bi bi-geo-alt me-1"></i><?= e($ks['dia_chi']) ?></p>
      <div class="rating-row">
        <span class="rating-score"><?= $score > 0 ? number_format($score, 1) : 'Mới' ?></span>
        <span><?= $stars ?></span>
        <span class="rating-count">(<?= (int)($ks['so_danh_gia'] ?? 0) ?> đánh giá)</span>
      </div>
      <div class="d-flex justify-content-between align-items-center mt-2">
        <div class="price">
          <?= vnd((int)$ks['gia_tu']) ?>
          <small class="ms-1">/ đêm</small>
        </div>
        <a href="<?= e(BASE_URL) ?>/index.php?page=hotel&id=<?= (int)$ks['id'] ?>" class="btn btn-sm btn-primary fw-semibold">
          Xem chi tiết
        </a>
      </div>
    </div>
  </div>
</div>
