<?php
$pageTitle = e($ks['ten']);
$diem = round((float)($ks['diem_tb'] ?? 0), 1);
$tongDG = (int)($ks['so_danh_gia'] ?? 0);
$infoVerified = ($ks['thong_tin_trang_thai'] ?? '') === 'da_xac_minh';
$priceVerified = ($ks['gia_trang_thai'] ?? '') === 'da_xac_minh' && (int)($ks['gia_tu'] ?? 0) > 0;
$coordinatesVerified = ($ks['toa_do_trang_thai'] ?? '') === 'da_xac_minh' && !empty($ks['toa_do_nguon']);
$mainPhotoVerified = image_is_verified($ks) && !empty($ks['hinh_chinh']);
$heroPhoto = $mainPhotoVerified ? $ks['hinh_chinh'] : ($hinhAnh[0]['duong_dan'] ?? '');
$heroPhotoSource = $mainPhotoVerified ? ($ks['hinh_chinh_nguon'] ?? '') : ($hinhAnh[0]['nguon_anh'] ?? '');
$galleryPhotos = array_values(array_filter($hinhAnh, static fn($photo) => $photo['duong_dan'] !== $heroPhoto));
$lat = $coordinatesVerified ? valid_coord(isset($ks['lat']) ? (float)$ks['lat'] : null, -90, 90) : null;
$lon = $coordinatesVerified ? valid_coord(isset($ks['lon']) ? (float)$ks['lon'] : null, -180, 180) : null;
$gmapQuery = urlencode($ks['ten'] . ' ' . ($infoVerified ? $ks['dia_chi'] : $ks['ten_khu_vuc']));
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

  <!-- Tiêu đề gọn -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <div class="d-flex gap-2 align-items-center mb-1">
        <span class="badge bg-primary px-3 py-1 fw-semibold"><?= e($ks['ten_loai_hinh']) ?></span>
        <span class="area-badge"><?= e($ks['ten_khu_vuc']) ?></span>
        <?php if ($infoVerified && $ks['so_sao'] > 0): ?>
          <span class="text-warning fw-bold">Hạng <?= (int)$ks['so_sao'] ?> sao</span>
        <?php endif; ?>
        <?php if ($diem > 0): ?>
          <span class="rating-badge" style="font-size:.85rem;padding:3px 10px"><?= number_format($diem, 1) ?></span>
          <span class="text-muted small"><?= $tongDG ?> đánh giá</span>
        <?php endif; ?>
      </div>
      <h1 class="fw-bold mb-0" style="font-size:1.7rem"><?= e($ks['ten']) ?></h1>
      <?php $googleRatingCompact = false; require APP . '/views/hotel/_google_rating.php'; ?>
      <?php if ($infoVerified): ?>
        <p class="text-muted small mb-0"><i class="bi bi-geo-alt me-1"></i><?= e($ks['dia_chi']) ?></p>
      <?php else: ?>
        <p class="text-muted small mb-0"><i class="bi bi-info-circle me-1"></i>Hồ sơ và địa chỉ đang chờ đối chiếu</p>
      <?php endif; ?>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <?php if ($lat && $lon): ?>
      <a href="https://www.google.com/maps/dir/?api=1&destination=<?= $lat ?>,<?= $lon ?>"
         target="_blank" rel="noopener" class="btn btn-sm btn-outline-success">
        <i class="bi bi-sign-turn-right me-1"></i>Chỉ đường
      </a>
      <?php endif; ?>
      <a href="https://www.google.com/maps/search/?api=1&query=<?= $gmapQuery ?>"
         target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-images me-1"></i>Ảnh & vị trí trên Google Maps
      </a>
    </div>
  </div>

  <!-- Giá + Tiện ích ngang gọn -->
  <?php if ($priceVerified || $tienIch): ?>
  <div class="d-flex flex-wrap align-items-center gap-3 mb-4 p-3 bg-white rounded-3 shadow-sm">
    <?php if ($priceVerified): ?>
      <div class="me-3">
        <span style="font-size:1.5rem;font-weight:800;color:#1a6fc4"><?= vnd((int)$ks['gia_tu']) ?></span>
        <span class="text-muted small">/ đêm (giá tham khảo, có thể thay đổi)</span>
      </div>
    <?php endif; ?>
    <?php if ($tienIch): ?>
      <div class="d-flex flex-wrap gap-1">
        <?php foreach ($tienIch as $ti): ?>
          <span class="amenity-chip"><?= e($ti['icon']) ?> <?= e($ti['ten']) ?></span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <div class="row g-4 hotel-detail-row">
    <!-- Nội dung chính -->
    <div class="col-lg-8">

      <!-- Gợi ý khách sạn tương tự — Vị trí nổi bật thứ 2 -->
      <section class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <h5 class="fw-bold">Khách sạn gần đây</h5>
        <p class="small text-muted">Trong bán kính 20 km; khoảng cách đường thẳng, đường đi thực tế có thể dài hơn.</p>
        <?php if (!$ganDay): ?><p class="text-muted">Chưa có khách sạn đủ dữ liệu tọa độ đã xác minh trong phạm vi này.</p><?php endif; ?>
        <?php foreach ($ganDay as $near): ?>
        <a class="d-block border-bottom py-3 text-decoration-none" href="<?= e(BASE_URL) ?>/index.php?page=hotel&amp;id=<?= (int)$near['id'] ?>">
          <strong><?= e($near['ten']) ?></strong>
          <span class="badge bg-primary ms-2">Khoảng <?= number_format($near['distance_km'], 1, ',', '.') ?> km</span>
          <small class="d-block text-muted mt-1"><?= e($near['dia_chi']) ?></small>
        </a>
        <?php endforeach; ?>
      </section>
      <?php if ($goiY): ?>
      <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <h5 class="fw-bold mb-1"><i class="bi bi-magic me-2 text-primary"></i>Gợi ý tương tự</h5>
        <p class="small text-muted mb-3">Điểm Google từ 3,0/5 đã đối chiếu; ưu tiên cùng khu vực và loại hình. Giá chỉ được so sánh khi cả hai cơ sở có mức giá đã xác minh.</p>
        <div class="d-flex flex-column gap-3">
          <?php foreach ($goiY as $g): ?>
          <a href="<?= e(BASE_URL) ?>/index.php?page=hotel&id=<?= (int)$g['id'] ?>" class="suggest-card">
            <?php if (image_is_verified($g) && !empty($g['hinh_chinh'])): ?>
              <img src="<?= e(optimized_image_url($g['hinh_chinh'], 220, 180)) ?>" alt="<?= e($g['ten']) ?>" loading="lazy"
                   onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
              <span class="image-placeholder" style="display:none"><i class="bi bi-image" aria-hidden="true"></i></span>
            <?php else: ?>
              <span class="image-placeholder"><i class="bi bi-image" aria-hidden="true"></i></span>
            <?php endif; ?>
            <div class="sc-body">
              <div class="sc-name"><?= e($g['ten']) ?></div>
              <div class="sc-area"><i class="bi bi-geo-alt me-1"></i><?= e($g['ten_khu_vuc']) ?></div>
              <div class="sc-price mt-1"><?= ($g['gia_trang_thai'] ?? '') === 'da_xac_minh' && (int)$g['gia_tu'] > 0 ? vnd((int)$g['gia_tu']) . '/đêm' : 'Chưa có giá xác minh' ?></div>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- Mô tả -->
      <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <h4 class="fw-bold mb-3">Về nơi lưu trú này</h4>
        <?php if ($infoVerified && !empty($ks['mo_ta'])): ?>
          <p class="text-muted lh-lg"><?= nl2br(e($ks['mo_ta'])) ?></p>
        <?php else: ?>
          <p class="text-muted lh-lg">Mô tả đang chờ xác minh.</p>
        <?php endif; ?>
        <?php if ($infoVerified && !empty($ks['thong_tin_nguon'])): ?>
          <div class="small text-muted">Nguồn đối chiếu:
            <?php foreach (array_filter(array_map('trim', explode('|', $ks['thong_tin_nguon']))) as $source): $safeSource = safe_web_url($source); if ($safeSource): $sourceHost = strtolower((string)parse_url($safeSource, PHP_URL_HOST)); $sourceLabel = $sourceHost; ?>
              <a href="<?= e($safeSource) ?>" target="_blank" rel="noopener noreferrer"><?= e($sourceLabel) ?></a>
            <?php endif; endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if ($infoVerified && ($ks['dien_thoai'] || $ks['email'] || $ks['website'])): ?>
        <hr>
        <div class="d-flex gap-4 flex-wrap">
          <?php if ($ks['dien_thoai']): ?>
          <a class="text-muted text-decoration-none" href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string)$ks['dien_thoai'])) ?>"><i class="bi bi-telephone me-1"></i><?= e($ks['dien_thoai']) ?></a>
          <?php endif; ?>
          <?php if ($ks['email']): ?>
          <a class="text-muted text-decoration-none" href="mailto:<?= e($ks['email']) ?>"><i class="bi bi-envelope me-1"></i><?= e($ks['email']) ?></a>
          <?php endif; ?>
          <?php if ($ks['website']): ?>
          <span class="text-muted"><i class="bi bi-globe me-1"></i><a href="<?= e(safe_web_url((string)$ks['website']) ?? '#') ?>" target="_blank" rel="noopener noreferrer">Trang web chính thức</a></span>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Đánh giá -->
      <div class="bg-white rounded-3 shadow-sm p-4 mb-4" id="danh-gia">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <h4 class="fw-bold mb-0"><i class="bi bi-chat-left-text me-2 text-success"></i>Đánh giá trên website</h4>
          <?php if ($tongDG > 0): ?>
            <div class="d-flex align-items-center gap-2">
              <span class="rating-badge" style="font-size:1rem;padding:6px 12px"><?= number_format($diem, 1) ?></span>
              <div class="small text-muted">Từ <?= $tongDG ?> đánh giá đã duyệt</div>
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
              <fieldset class="border-0 p-0 m-0">
                <legend class="form-label fw-semibold">Điểm đánh giá</legend>
                <div class="d-flex gap-1 fs-2" role="radiogroup" aria-label="Điểm đánh giá" tabindex="-1">
                  <?php for ($i = 1; $i <= 5; $i++): ?>
                    <button type="button" class="star-pick btn p-0 fs-2" data-v="<?= $i ?>" role="radio" aria-checked="<?= $i === 5 ? 'true' : 'false' ?>" aria-label="<?= $i ?> sao" style="color:#f7a600;line-height:1">★</button>
                  <?php endfor; ?>
                </div>
              </fieldset>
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

    <!-- Sidebar -->
    <div class="col-lg-4 hotel-detail-sidebar">
      <!-- Ảnh hoặc placeholder -->
      <?php if ($heroPhoto): ?>
        <div class="bg-white rounded-3 shadow-sm p-3 mb-4">
          <a href="<?= e(optimized_image_url($heroPhoto, 1600, 1000)) ?>" data-hotel-photo data-caption="<?= e($ks['ten']) ?>" target="_blank" rel="noopener"><img src="<?= e(optimized_image_url($heroPhoto, 600, 400)) ?>"
               alt="<?= e($ks['ten']) ?>" class="rounded-3 w-100 shadow-sm" loading="lazy"></a>
          <?php if ($safePhotoSource = safe_web_url((string)$heroPhotoSource)): ?><p class="hotel-photo-source"><i class="bi bi-camera me-1"></i><a href="<?= e($safePhotoSource) ?>" target="_blank" rel="noopener noreferrer">Xem nguồn ảnh</a></p><?php endif; ?>
          <?php if ($galleryPhotos): ?>
            <div class="d-flex flex-wrap gap-2 mt-2">
              <?php foreach ($galleryPhotos as $img): ?>
                <div class="detail-gallery-item">
                  <a href="<?= e(optimized_image_url($img['duong_dan'], 1600, 1000)) ?>" data-hotel-photo data-caption="<?= e($img['alt_text'] ?: $ks['ten']) ?>" target="_blank" rel="noopener"><img src="<?= e(optimized_image_url($img['duong_dan'], 300, 200)) ?>"
                       alt="<?= e($img['alt_text'] ?: $ks['ten']) ?>" class="rounded-2 shadow-sm" style="width:100%;height:100px;object-fit:cover" loading="lazy"></a>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div class="bg-white rounded-3 shadow-sm p-4 mb-4 text-center">
          <i class="bi bi-buildings fs-1 text-secondary mb-2 d-block"></i>
          <span class="text-muted small d-block">Chưa có ảnh thực tế được xác minh</span>
          <a href="https://www.google.com/maps/search/?api=1&query=<?= $gmapQuery ?>"
             target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary mt-2">
            <i class="bi bi-images me-1"></i>Xem ảnh trên Google Maps
          </a>
        </div>
      <?php endif; ?>

      <!-- Giá phòng & liên hệ -->
      <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <h5 class="fw-bold mb-1">Giá phòng</h5>
        <?php if ($priceVerified): ?>
          <div style="font-size:2rem;font-weight:800;color:#1a6fc4"><?= vnd((int)$ks['gia_tu']) ?></div>
          <div class="text-muted small">/ đêm · giá tham khảo, có thể thay đổi</div>
        <?php else: ?><div class="text-muted small">Chưa có giá xác minh</div><?php endif; ?>
        <hr>
        <?php if ($infoVerified && $ks['dien_thoai']): ?>
          <a class="text-muted text-decoration-none d-block mb-2" href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string)$ks['dien_thoai'])) ?>"><i class="bi bi-telephone me-1"></i><?= e($ks['dien_thoai']) ?></a>
        <?php endif; ?>
        <div class="mt-3">
          <a href="https://www.google.com/maps/search/?api=1&query=<?= $gmapQuery ?>"
             target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm w-100">
            <i class="bi bi-geo-alt-fill me-1"></i>Xem vị trí & ảnh trên Google Maps
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require APP . '/views/layouts/footer.php'; ?>
