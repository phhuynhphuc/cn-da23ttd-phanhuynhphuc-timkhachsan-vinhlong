<?php
$pageTitle = e($ks['ten']);
$diem = round((float)($ks['diem_tb'] ?? 0), 1);
$tongDG = (int)($ks['so_danh_gia'] ?? 0);
$lat = valid_coord(isset($ks['lat']) ? (float)$ks['lat'] : null, -90, 90);
$lon = valid_coord(isset($ks['lon']) ? (float)$ks['lon'] : null, -180, 180);
require APP . '/views/layouts/header.php';
?>

<div class="bg-light border-bottom py-2">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>/index.php">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>/index.php?page=search&khu_vuc=<?= (int)$ks['khu_vuc_id'] ?>"><?= e($ks['ten_khu_vuc']) ?></a></li>
        <li class="breadcrumb-item active"><?= e($ks['ten']) ?></li>
      </ol>
    </nav>
  </div>
</div>

<div class="container my-4">

  <!-- Tiêu đề -->
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
    <div>
      <div class="d-flex gap-2 align-items-center mb-1">
        <span class="badge bg-primary px-3 py-1 fw-semibold"><?= e($ks['ten_loai_hinh']) ?></span>
        <span class="area-badge"><?= e($ks['ten_khu_vuc']) ?></span>
        <?php if ($ks['so_sao'] > 0): ?>
          <span class="text-warning fw-bold"><?= str_repeat('★', (int)$ks['so_sao']) ?></span>
        <?php endif; ?>
      </div>
      <h1 class="fw-bold mb-1" style="font-size:1.9rem"><?= e($ks['ten']) ?></h1>
      <p class="text-muted mb-0"><i class="bi bi-geo-alt me-1"></i><?= e($ks['dia_chi']) ?></p>
    </div>
    <div class="text-end">
      <div class="rating-badge"><?= $diem > 0 ? number_format($diem, 1) : 'Mới' ?></div>
      <div class="small text-muted mt-1"><?= $tongDG ?> đánh giá</div>
    </div>
  </div>

  <!-- Gallery -->
  <div class="detail-gallery mb-4">
    <div class="row g-2">
      <div class="col-md-8">
        <img src="<?= e($ks['hinh_chinh'] ?: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=900') ?>"
             alt="<?= e($ks['ten']) ?>" class="main-img rounded-3 w-100">
      </div>
      <div class="col-md-4">
        <?php $gallery = array_slice($hinhAnh, 0, 2); ?>
        <?php if ($gallery): ?>
          <div class="thumb-grid h-100">
            <?php foreach ($gallery as $img): ?>
              <img src="<?= e($img['duong_dan']) ?>" alt="<?= e($img['alt_text'] ?: $ks['ten']) ?>" class="rounded-2">
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="bg-light rounded-3 h-100 d-flex align-items-center justify-content-center text-muted">
            <i class="bi bi-image fs-1"></i>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- Nội dung chính -->
    <div class="col-lg-8">

      <!-- Mô tả -->
      <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <h4 class="fw-bold mb-3">Về nơi lưu trú này</h4>
        <p class="text-muted lh-lg"><?= nl2br(e($ks['mo_ta'] ?? 'Thông tin đang được cập nhật.')) ?></p>
        <?php if ($ks['dien_thoai'] || $ks['email']): ?>
        <hr>
        <div class="d-flex gap-4 flex-wrap">
          <?php if ($ks['dien_thoai']): ?>
          <a href="tel:<?= e($ks['dien_thoai']) ?>" class="text-decoration-none text-primary">
            <i class="bi bi-telephone me-1"></i><?= e($ks['dien_thoai']) ?>
          </a>
          <?php endif; ?>
          <?php if ($ks['email']): ?>
          <a href="mailto:<?= e($ks['email']) ?>" class="text-decoration-none text-primary">
            <i class="bi bi-envelope me-1"></i><?= e($ks['email']) ?>
          </a>
          <?php endif; ?>
          <?php if ($ks['website']): ?>
          <a href="<?= e($ks['website']) ?>" target="_blank" rel="noopener" class="text-decoration-none text-primary">
            <i class="bi bi-globe me-1"></i>Website
          </a>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Tiện ích -->
      <?php if ($tienIch): ?>
      <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <h4 class="fw-bold mb-3"><i class="bi bi-stars me-2 text-warning"></i>Tiện ích nổi bật</h4>
        <div>
          <?php foreach ($tienIch as $ti): ?>
            <span class="amenity-chip"><?= e($ti['icon']) ?> <?= e($ti['ten']) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- Bản đồ -->
      <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="fw-bold mb-0"><i class="bi bi-map me-2 text-primary"></i>Vị trí</h4>
          <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($ks['dia_chi']) ?>"
             target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-box-arrow-up-right me-1"></i>Mở Google Maps
          </a>
        </div>
        <div id="detail-map" class="rounded-3 overflow-hidden" style="height:340px"></div>
        <?php if (!$lat || !$lon): ?>
          <p class="text-muted small mt-2 mb-0"><i class="bi bi-info-circle me-1"></i>Chưa có tọa độ chính xác — hiển thị theo địa chỉ.</p>
        <?php endif; ?>
      </div>

      <!-- Đánh giá -->
      <div class="bg-white rounded-3 shadow-sm p-4 mb-4" id="danh-gia">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <h4 class="fw-bold mb-0"><i class="bi bi-chat-left-text me-2 text-success"></i>Đánh giá của khách</h4>
          <?php if ($tongDG > 0): ?>
            <div class="d-flex align-items-center gap-2">
              <span class="rating-badge" style="font-size:1rem;padding:6px 12px"><?= number_format($diem, 1) ?></span>
              <div class="small text-muted"><?= $tongDG ?> đánh giá</div>
            </div>
          <?php endif; ?>
        </div>

        <?php if (!$danhGia): ?>
          <p class="text-muted">Chưa có đánh giá. Hãy là người đầu tiên đánh giá!</p>
        <?php else: ?>
          <?php foreach ($danhGia as $dg): ?>
          <div class="review-card">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="review-author"><i class="bi bi-person-circle me-1 text-primary"></i><?= e($dg['ho_ten']) ?></span>
              <span class="review-date"><?= date('d/m/Y', strtotime($dg['created_at'])) ?></span>
            </div>
            <div class="stars mb-1"><?= str_repeat('★', (int)$dg['diem']) ?><span class="stars-empty"><?= str_repeat('★', 5 - (int)$dg['diem']) ?></span></div>
            <p class="mb-0 small lh-lg"><?= nl2br(e($dg['noi_dung'])) ?></p>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <!-- Form đánh giá -->
        <?php if (auth()): ?>
          <?php
          $daDG = (new DanhGiaModel())->daDanhGia((int)$ks['id'], (int)auth()['id']);
          ?>
          <?php if (!$daDG): ?>
          <hr class="my-4">
          <h5 class="fw-bold mb-3">Viết đánh giá của bạn</h5>
          <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=review">
            <?= csrf_field() ?>
            <input type="hidden" name="ks_id" value="<?= (int)$ks['id'] ?>">
            <input type="hidden" name="diem" id="diem-input" value="5">
            <div class="mb-3">
              <label class="form-label fw-semibold">Điểm đánh giá</label>
              <div class="d-flex gap-1 fs-2">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <span class="star-pick" data-v="<?= $i ?>" style="cursor:pointer;color:#f7a600;user-select:none">★</span>
                <?php endfor; ?>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Nội dung đánh giá <small class="text-muted">(10–1000 ký tự)</small></label>
              <textarea name="noi_dung" class="form-control" rows="4" required minlength="10" maxlength="1000"
                placeholder="Chia sẻ trải nghiệm của bạn tại đây..."></textarea>
            </div>
            <button class="btn btn-primary fw-bold"><i class="bi bi-send me-1"></i>Gửi đánh giá</button>
            <small class="text-muted d-block mt-2">Đánh giá sẽ được kiểm duyệt trước khi hiển thị.</small>
          </form>
          <?php else: ?>
            <div class="alert alert-info small mt-3"><i class="bi bi-info-circle me-1"></i>Bạn đã đánh giá cơ sở lưu trú này.</div>
          <?php endif; ?>
        <?php else: ?>
          <div class="alert alert-warning small mt-3">
            <i class="bi bi-person me-1"></i>
            <a href="<?= e(BASE_URL) ?>/index.php?page=login">Đăng nhập</a> để gửi đánh giá.
          </div>
        <?php endif; ?>
      </div>

    </div>

    <!-- Sidebar gợi ý -->
    <div class="col-lg-4">
      <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <h5 class="fw-bold mb-1">Giá phòng</h5>
        <div style="font-size:2rem;font-weight:800;color:#1a6fc4">
          <?= vnd((int)$ks['gia_tu']) ?>
        </div>
        <div class="text-muted small">/ đêm, giá tham khảo</div>
        <hr>
        <p class="small text-muted mb-2">Liên hệ trực tiếp với cơ sở để biết giá chính xác và đặt phòng.</p>
        <?php if ($ks['dien_thoai']): ?>
          <a href="tel:<?= e($ks['dien_thoai']) ?>" class="btn btn-primary w-100 fw-bold mb-2">
            <i class="bi bi-telephone me-1"></i>Gọi ngay: <?= e($ks['dien_thoai']) ?>
          </a>
        <?php endif; ?>
        <?php if ($ks['email']): ?>
          <a href="mailto:<?= e($ks['email']) ?>" class="btn btn-outline-primary w-100 fw-semibold">
            <i class="bi bi-envelope me-1"></i>Gửi email
          </a>
        <?php endif; ?>
        <?php if ($ks['website']): ?>
          <a href="<?= e($ks['website']) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary w-100 fw-semibold mt-2">
            <i class="bi bi-globe me-1"></i>Website chính thức
          </a>
        <?php endif; ?>
      </div>

      <!-- Gợi ý CBF -->
      <?php if ($goiY): ?>
      <div class="bg-white rounded-3 shadow-sm p-4">
        <h5 class="fw-bold mb-1"><i class="bi bi-magic me-2 text-primary"></i>Gợi ý tương tự</h5>
        <p class="small text-muted mb-3">Dựa theo khu vực, loại hình và mức giá</p>
        <div class="d-flex flex-column gap-3">
          <?php foreach ($goiY as $g): ?>
          <a href="<?= e(BASE_URL) ?>/index.php?page=hotel&id=<?= (int)$g['id'] ?>" class="suggest-card">
            <img src="<?= e($g['hinh_chinh'] ?: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400') ?>"
                 alt="<?= e($g['ten']) ?>">
            <div class="sc-body">
              <div class="sc-name"><?= e($g['ten']) ?></div>
              <div class="sc-area"><i class="bi bi-geo-alt me-1"></i><?= e($g['ten_khu_vuc']) ?></div>
              <div class="sc-price mt-1"><?= vnd((int)$g['gia_tu']) ?>/đêm</div>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  initDetailMap('detail-map',
    <?= json_encode($lat) ?>,
    <?= json_encode($lon) ?>,
    <?= json_encode($ks['ten']) ?>,
    <?= json_encode($ks['dia_chi']) ?>
  );
});
</script>

<?php require APP . '/views/layouts/footer.php'; ?>
