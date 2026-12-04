<?php
$pageTitle = 'Tìm kiếm khách sạn';
require APP . '/views/layouts/header.php';
function qstr(array $filter, array $merge = []): string {
    $p = array_merge($filter, $merge);
    unset($p['gia_bat_buoc']);
    unset($p['khu_vuc_ids']);
    unset($p['page']);
    $p['page'] = 'search';
    return rtrim(BASE_URL, '/') . '/index.php?' . http_build_query($p);
}
?>

<?php
$tinhDangChon = null;
foreach ($tinhs as $tinhItem) {
    if ((string)$tinhItem['id'] === (string)$filter['tinh']) {
        $tinhDangChon = $tinhItem;
        break;
    }
}
?>

<!-- Tờ kết quả trên nền trung tính -->
<main class="search-page">
  <div class="search-sheet">
    <nav aria-label="Điều hướng" class="search-breadcrumb"><a href="<?= e(BASE_URL) ?>/index.php">Trang chủ</a><span aria-hidden="true">/</span><span aria-current="page">Tìm kiếm</span></nav>
    <header class="search-heading">
      <div><p class="search-kicker">Vĩnh Long · Trà Vinh · Bến Tre</p><h1>
        <?php if ($filter['q']): ?>
          Kết quả cho: <em>“<?= e($filter['q']) ?>”</em><?= $tinhDangChon ? ' tại ' . e($tinhDangChon['ten']) : '' ?>
        <?php elseif ($tinhDangChon): ?>
          Cơ sở lưu trú tại <?= e($tinhDangChon['ten']) ?>
        <?php else: ?>
          Cơ sở lưu trú tại Vĩnh Long, Trà Vinh &amp; Bến Tre
        <?php endif; ?>
      </h1></div>
      <p class="search-total"><strong><?= (int)$tongSo ?></strong><span>kết quả</span></p>
    </header>
    <?php
    $mapsReferenceQuery = $destination
        ? 'Khách sạn gần ' . $destination['query']
        : trim('Khách sạn ' . $filter['q'] . ' miền Tây');
    if (!$destination && $filter['khu_vuc'] !== '') {
        foreach ($khuVuc as $area) {
            if ((string)$area['id'] === (string)$filter['khu_vuc']) {
                $mapsReferenceQuery = trim('Khách sạn ' . $filter['q'] . ' ' . $area['ten']);
                break;
            }
        }
    }
    ?>
    <div class="destination-search-context">
      <i class="bi bi-star-fill" aria-hidden="true"></i>
      <div><strong>Đề xuất có điểm Google từ 3,0/5</strong><p>Chỉ gồm cơ sở có điểm và nguồn đánh giá đã đối chiếu. Xem thêm các nơi khác trên Google Maps để tham khảo.</p></div>
      <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode($mapsReferenceQuery)) ?>" target="_blank" rel="noopener noreferrer">Tham khảo thêm trên Google Maps <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
    </div>
    <?php if ($destination): ?>
      <div class="destination-search-context">
        <i class="bi bi-geo-alt-fill"></i>
        <div>
          <strong>Nơi nghỉ gần <?= e($destination['name']) ?></strong>
          <p>
            <?php if (isset($filter['near_lat'])): ?>
              <?= $filter['sort'] === 'distance' ? 'Xếp gần đến xa trong bán kính' : 'Trong bán kính' ?>
              <?= (int)$filter['radius_km'] ?> km, tính đường thẳng từ <?= e($destination['distance_anchor']) ?>.
              Khoảng cách di chuyển thực tế có thể dài hơn.
            <?php else: ?>
              Chưa có tọa độ điểm đến; danh sách theo khu vực.
            <?php endif; ?>
          </p>
        </div>
        <?php if (isset($destination['intro'])): ?>
          <a href="<?= e(app_url('/index.php?page=explore&diem_den=' . $destination['id'])) ?>">Xem điểm đến <i class="bi bi-arrow-up-right"></i></a>
        <?php elseif (!empty($destination['source'])): ?>
          <a href="<?= e($destination['source']) ?>" target="_blank" rel="noopener">Thông tin địa điểm <i class="bi bi-arrow-up-right"></i></a>
        <?php endif; ?>
        <a href="<?= e(app_url('/index.php?page=search')) ?>">Bỏ điểm đến</a>
      </div>
    <?php endif; ?>
    <div class="row g-4 search-layout">

    <!-- Sidebar bộ lọc -->
    <div class="col-lg-3">
      <details class="filter-sidebar" id="filter-panel">
        <summary class="filter-title"><i class="bi bi-sliders me-2" aria-hidden="true"></i>Bộ lọc tìm kiếm</summary>
        <form method="get" action="<?= e(BASE_URL) ?>/index.php" id="filter-form">
          <input type="hidden" name="page" value="search">
          <input type="hidden" name="sort" value="<?= e($filter['sort']) ?>">
          <?php if ($destination): ?><input type="hidden" name="diem_den" value="<?= e($destination['id']) ?>"><?php endif; ?>

          <div class="mb-3">
            <label class="form-label fw-semibold small">Từ khóa</label>
            <input type="text" name="q" class="form-control form-control-sm" value="<?= e($filter['q']) ?>" placeholder="Tên khách sạn, địa chỉ...">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold small">Tỉnh</label>
            <select name="tinh" class="form-select form-select-sm" data-district-province>
              <option value="">Tất cả tỉnh</option>
              <?php foreach ($tinhs as $tinh): ?>
                <option value="<?= (int)$tinh['id'] ?>" <?= (string)$filter['tinh'] === (string)$tinh['id'] ? 'selected' : '' ?>><?= e($tinh['ten']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold small">Khu vực</label>
            <select name="khu_vuc" class="form-select form-select-sm" data-district-select>
              <option value="">Tất cả khu vực</option>
              <?php foreach ($khuVuc as $kv): ?>
                <option value="<?= $kv['id'] ?>" data-province-id="<?= (int)($kv['tinh_id'] ?? 0) ?>" <?= $filter['khu_vuc'] == $kv['id'] ? 'selected' : '' ?>><?= e($kv['ten']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold small">Loại hình</label>
            <select name="loai_hinh" class="form-select form-select-sm">
              <option value="">Tất cả loại hình</option>
              <?php foreach ($loaiHinh as $lh): ?>
                <option value="<?= $lh['id'] ?>" <?= $filter['loai_hinh'] == $lh['id'] ? 'selected' : '' ?>><?= e($lh['icon']) ?> <?= e($lh['ten']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <fieldset class="mb-3">
            <legend class="form-label fw-semibold small">Khoảng giá / đêm (đồng)</legend>
            <?php if ($hasVerifiedPrices): ?>
            <small class="form-text d-block mb-1">Lọc theo giá khởi điểm đã xác minh.</small>
            <div class="d-flex gap-2 align-items-center">
              <input type="number" name="gia_min" aria-label="Giá tối thiểu" class="form-control form-control-sm" placeholder="Từ" value="<?= e($filter['gia_min']) ?>" min="0">
              <span class="text-muted">—</span>
              <input type="number" name="gia_max" aria-label="Giá tối đa" class="form-control form-control-sm" placeholder="Đến" value="<?= e($filter['gia_max']) ?>" min="0">
            </div>
            <?php else: ?>
            <small class="form-text d-block">Danh sách hiện chưa có cơ sở nào có giá đã xác minh.</small>
            <?php endif; ?>
            <?php if ($filter['gia_min'] !== '' || $filter['gia_max'] !== ''): ?>
            <a class="small" href="<?= e(qstr($filter, ['gia_min'=>null, 'gia_max'=>null, 'trang'=>1])) ?>">Bỏ lọc giá</a>
            <?php endif; ?>
          </fieldset>

          <div class="mb-3">
            <label class="form-label fw-semibold small">Tiện ích</label>
            <?php foreach ($tienIch as $ti): ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="tien_ich[]" value="<?= $ti['id'] ?>" id="ti<?= $ti['id'] ?>"
                <?= in_array((int)$ti['id'], $filter['tien_ich'] ?? [], true) ? 'checked' : '' ?>>
              <label class="form-check-label small" for="ti<?= $ti['id'] ?>"><?= e($ti['icon']) ?> <?= e($ti['ten']) ?></label>
            </div>
            <?php endforeach; ?>
          </div>

          <button type="submit" class="btn btn-primary w-100 fw-semibold">
            <i class="bi bi-search me-1" aria-hidden="true"></i>Áp dụng bộ lọc
          </button>
          <a href="<?= e(BASE_URL) ?>/index.php?page=search" class="btn btn-outline-secondary w-100 mt-2">Xóa bộ lọc</a>
        </form>
      </details>
    </div>

    <!-- Kết quả -->
    <div class="col-lg-9">
      <!-- Toolbar sort -->
      <?php if ($tongSo > 1): ?>
      <div class="d-flex gap-2 flex-wrap mb-3">
        <?php
        $sorts = ['moi'=>'Mới nhất','google'=>'Điểm Google cao nhất','diem'=>'Đánh giá trên website'];
        if (isset($filter['near_lat'])) $sorts = ['distance'=>'Gần nhất'] + $sorts;
        foreach ($sorts as $k => $label): ?>
        <a href="<?= e(qstr($filter, ['sort' => $k, 'trang' => 1])) ?>"
           <?= $filter['sort'] === $k ? 'aria-current="true"' : '' ?>
           class="btn btn-sm <?= $filter['sort'] === $k ? 'btn-primary' : 'btn-outline-secondary' ?> fw-semibold">
          <?= $label ?>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <!-- Grid kết quả -->
      <?php if (!$khachSan): ?>
      <div class="text-center py-5" role="status">
        <i class="bi bi-search fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
        <h4 class="text-muted">Không tìm thấy cơ sở lưu trú phù hợp</h4>
        <p class="text-muted">Thử thay đổi từ khóa hoặc bỏ bớt bộ lọc.</p>
        <a href="<?= e(BASE_URL) ?>/index.php?page=search" class="btn btn-primary mt-2">Xem tất cả</a>
      </div>
      <?php else: ?>
      <div class="row g-4">
        <?php foreach ($khachSan as $ks): ?>
          <?php require APP . '/views/hotel/_card.php'; ?>
        <?php endforeach; ?>
      </div>

      <!-- Phân trang -->
      <?php if ($tongTrang > 1): ?>
      <nav class="mt-4" aria-label="Phân trang">
        <ul class="pagination justify-content-center flex-wrap">
          <?php if ($trang > 1): ?>
            <li class="page-item"><a class="page-link" href="<?= e(qstr($filter, ['trang' => $trang - 1])) ?>">‹ Trước</a></li>
          <?php endif; ?>
          <?php for ($i = max(1, $trang - 2); $i <= min($tongTrang, $trang + 2); $i++): ?>
            <li class="page-item <?= $i === $trang ? 'active' : '' ?>">
              <a class="page-link" href="<?= e(qstr($filter, ['trang' => $i])) ?>" <?= $i === $trang ? 'aria-current="page"' : '' ?>><?= $i ?></a>
            </li>
          <?php endfor; ?>
          <?php if ($trang < $tongTrang): ?>
            <li class="page-item"><a class="page-link" href="<?= e(qstr($filter, ['trang' => $trang + 1])) ?>">Sau ›</a></li>
          <?php endif; ?>
        </ul>
      </nav>
      <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
  </div>
</main>

<script>
const filterPanel = document.getElementById('filter-panel');
if (filterPanel && window.matchMedia('(min-width: 992px)').matches) filterPanel.open = true;

</script>

<?php require APP . '/views/layouts/footer.php'; ?>
