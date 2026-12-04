<?php
/* Shared public hotel card. */
$score = round((float)($ks['diem_tb'] ?? 0), 1);
$infoVerified = ($ks['thong_tin_trang_thai'] ?? '') === 'da_xac_minh';
$priceVerified = ($ks['gia_trang_thai'] ?? '') === 'da_xac_minh' && (int)($ks['gia_tu'] ?? 0) > 0;
$imgUrl = image_is_verified($ks) && !empty($ks['hinh_chinh']) ? optimized_image_url($ks['hinh_chinh'], 600, 400) : '';
?>
<div class="col-md-6 col-xl-4">
  <article class="hotel-card">
    <div class="img-wrap">
      <a class="hotel-image-link" href="<?= e(BASE_URL) ?>/index.php?page=hotel&id=<?= (int)$ks['id'] ?>" aria-label="Xem chi tiết <?= e($ks['ten']) ?>">
      <?php if ($imgUrl): ?>
        <img src="<?= e($imgUrl) ?>" alt="<?= e($ks['ten']) ?>" loading="lazy"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        <span class="image-placeholder" style="display:none"><i class="bi bi-image" aria-hidden="true"></i><span><?= e($ks['ten']) ?></span></span>
      <?php else: ?>
        <span class="image-placeholder"><i class="bi bi-buildings" aria-hidden="true"></i><span>Chưa có ảnh được xác minh</span></span>
      <?php endif; ?>
      </a>
      <span class="badge-type"><?= e($ks['ten_loai_hinh']) ?></span>
      <?php if ($infoVerified && !empty($ks['so_sao']) && (int)$ks['so_sao'] > 0): ?>
        <span class="badge-star">Hạng <?= (int)$ks['so_sao'] ?> sao</span>
      <?php endif; ?>
    </div>
    <div class="card-body">
      <?php if (isset($ks['distance_km'])): ?><div class="small text-primary fw-bold mb-2"><i class="bi bi-geo-alt me-1"></i>Cách khoảng <?= number_format((float)$ks['distance_km'], 1, ',', '.') ?> km</div><?php endif; ?>
      <?php if (!$infoVerified): ?><span class="badge text-bg-light border text-secondary mb-1">Thông tin đang chờ đối chiếu</span><?php endif; ?>
      <a href="<?= e(BASE_URL) ?>/index.php?page=hotel&id=<?= (int)$ks['id'] ?>" class="hotel-name d-block mt-1"><?= e($ks['ten']) ?></a>
      <p class="location mt-1"><i class="bi bi-geo-alt me-1"></i><?= $infoVerified ? e($ks['dia_chi']) : 'Địa chỉ đang chờ xác minh' ?></p>
      <?php $googleRatingCompact = true; require APP . '/views/hotel/_google_rating.php'; ?>
      <?php if ($score > 0 || !google_rating_is_verified($ks)): ?><div class="rating-row">
        <?php if ($infoVerified && $score > 0): ?>
          <span class="rating-score"><?= number_format($score, 1) ?></span>
          <span class="rating-count"><?= (int)($ks['so_danh_gia'] ?? 0) ?> đánh giá trên website</span>
        <?php elseif (!google_rating_is_verified($ks)): ?><span class="rating-count text-muted">Chưa đối chiếu điểm Google</span><?php endif; ?>
      </div><?php endif; ?>
      <div class="d-flex justify-content-between align-items-center gap-2 mt-2">
        <div class="price">
          <?php if ($priceVerified): ?><?= vnd((int)$ks['gia_tu']) ?><small class="ms-1">/ đêm</small><span class="d-block text-muted" style="font-size:.68rem">Giá tham khảo, có thể thay đổi</span>
          <?php else: ?><span class="text-muted">Chưa có giá xác minh</span><?php endif; ?>
        </div>
        <a href="<?= e(BASE_URL) ?>/index.php?page=hotel&id=<?= (int)$ks['id'] ?>" class="btn btn-sm btn-primary fw-semibold flex-shrink-0">Xem chi tiết</a>
      </div>
    </div>
  </article>
</div>
