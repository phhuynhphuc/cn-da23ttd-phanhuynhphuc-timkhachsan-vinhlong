<?php if (google_rating_is_verified($ks)): ?>
<div class="google-rating-block <?= !empty($googleRatingCompact) ? 'google-rating-block--compact' : '' ?>">
  <a href="<?= e($ks['google_source_url']) ?>" target="_blank" rel="noopener noreferrer" class="google-rating-link" aria-label="<?= e(number_format((float)$ks['google_rating'], 1)) ?> trên 5 từ <?= (int)$ks['google_review_count'] ?> đánh giá Google">
    <span class="google-rating-value"><i class="bi bi-star-fill" aria-hidden="true"></i> <?= number_format((float)$ks['google_rating'], 1) ?><small>/5</small></span>
    <span><strong>Google</strong><small><?= number_format((int)$ks['google_review_count'], 0, ',', '.') ?> đánh giá <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></small></span>
  </a>
  <span class="google-rating-date">Đối chiếu <?= date('d/m/Y', strtotime($ks['google_checked_at'])) ?><?= empty($googleRatingCompact) ? ' · điểm có thể thay đổi; mở Google để xem hiện tại.' : '' ?></span>
</div>
<?php elseif (empty($googleRatingCompact)): ?>
  <p class="hotel-photo-source">Chưa đối chiếu được điểm Google của cơ sở này. <a href="<?= e(external_photo_link($ks['ten'], $ks['dia_chi'])) ?>" target="_blank" rel="noopener noreferrer">Tra cứu trên Google Maps <i class="bi bi-box-arrow-up-right"></i></a></p>
<?php endif; ?>
