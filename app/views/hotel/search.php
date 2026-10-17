<?php
$pageTitle = 'Tìm kiếm khách sạn';
require APP . '/views/layouts/header.php';
function qstr(array $merge = []): string {
    $p = array_merge([
        'q'        => $_GET['q'] ?? '',
        'khu_vuc'  => $_GET['khu_vuc'] ?? '',
        'loai_hinh'=> $_GET['loai_hinh'] ?? '',
        'gia_min'  => $_GET['gia_min'] ?? '',
        'gia_max'  => $_GET['gia_max'] ?? '',
        'sort'     => $_GET['sort'] ?? 'moi',
        'trang'    => $_GET['trang'] ?? 1,
    ], $merge);
    unset($p['page']);
    $p['page'] = 'search';
    return e(BASE_URL) . '/index.php?' . http_build_query($p);
}
?>

<!-- Header kết quả -->
<div class="bg-primary text-white py-3">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 text-white-50 small">
        <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>/index.php" class="text-white-50">Trang chủ</a></li>
        <li class="breadcrumb-item active text-white">Tìm kiếm</li>
      </ol>
    </nav>
    <h1 class="h4 text-white mb-0 mt-1">
      <?= $filter['q'] ? 'Kết quả cho: <em>"' . e($filter['q']) . '"</em>' : 'Tất cả cơ sở lưu trú tại Vĩnh Long' ?>
    </h1>
    <small class="text-warning fw-semibold">Tìm thấy <?= $tongSo ?> địa điểm</small>
  </div>
</div>

<div class="container my-4">
  <div class="row g-4">

    <!-- Sidebar bộ lọc -->
    <div class="col-lg-3">
      <div class="filter-sidebar">
        <div class="filter-title"><i class="bi bi-sliders me-2 text-primary"></i>Bộ lọc tìm kiếm</div>
        <form method="get" action="<?= e(BASE_URL) ?>/index.php" id="filter-form">
          <input type="hidden" name="page" value="search">

          <div class="mb-3">
            <label class="form-label fw-semibold small">Từ khóa</label>
            <input type="text" name="q" class="form-control form-control-sm" value="<?= e($filter['q']) ?>" placeholder="Tên khách sạn, địa chỉ...">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold small">Khu vực</label>
            <select name="khu_vuc" class="form-select form-select-sm">
              <option value="">Tất cả khu vực</option>
              <?php foreach ($khuVuc as $kv): ?>
                <option value="<?= $kv['id'] ?>" <?= $filter['khu_vuc'] == $kv['id'] ? 'selected' : '' ?>><?= e($kv['ten']) ?></option>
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

          <div class="mb-3">
            <label class="form-label fw-semibold small">Khoảng giá / đêm</label>
            <div class="d-flex gap-2 align-items-center">
              <input type="number" name="gia_min" class="form-control form-control-sm" placeholder="Từ" value="<?= e($filter['gia_min']) ?>" min="0">
              <span class="text-muted">—</span>
              <input type="number" name="gia_max" class="form-control form-control-sm" placeholder="Đến" value="<?= e($filter['gia_max']) ?>" min="0">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold small">Tiện ích</label>
            <?php foreach ($tienIch as $ti): ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="tien_ich[]" value="<?= $ti['id'] ?>" id="ti<?= $ti['id'] ?>"
                <?= in_array($ti['id'], $filter['tien_ich'] ?? [], true) ? 'checked' : '' ?>>
              <label class="form-check-label small" for="ti<?= $ti['id'] ?>"><?= e($ti['icon']) ?> <?= e($ti['ten']) ?></label>
            </div>
            <?php endforeach; ?>
          </div>

          <button type="submit" class="btn btn-primary w-100 btn-sm fw-bold">
            <i class="bi bi-search me-1"></i>Tìm kiếm
          </button>
          <a href="<?= e(BASE_URL) ?>/index.php?page=search" class="btn btn-outline-secondary w-100 btn-sm mt-2">Xóa bộ lọc</a>
        </form>
      </div>
    </div>

    <!-- Kết quả -->
    <div class="col-lg-9">
      <!-- Toolbar sort -->
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="d-flex gap-2 flex-wrap">
          <?php
          $sorts = ['moi'=>'Mới nhất','gia_asc'=>'Giá thấp nhất','gia_desc'=>'Giá cao nhất','diem'=>'Đánh giá tốt nhất'];
          foreach ($sorts as $k => $label): ?>
          <a href="<?= e(qstr(['sort' => $k, 'trang' => 1])) ?>"
             class="btn btn-sm <?= $filter['sort'] === $k ? 'btn-primary' : 'btn-outline-secondary' ?> fw-semibold">
            <?= $label ?>
          </a>
          <?php endforeach; ?>
        </div>
        <button class="btn btn-sm btn-outline-primary" id="toggle-map-btn">
          <i class="bi bi-map me-1"></i>Bản đồ
        </button>
      </div>

      <!-- Bản đồ tìm kiếm (ẩn mặc định) -->
      <div id="search-map-wrap" class="map-section mb-4" style="display:none">
        <div id="search-map"></div>
      </div>

      <!-- Grid kết quả -->
      <?php if (!$khachSan): ?>
      <div class="text-center py-5">
        <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
        <h4 class="text-muted">Không tìm thấy cơ sở lưu trú phù hợp</h4>
        <p class="text-muted">Thử thay đổi từ khóa hoặc bỏ bớt bộ lọc</p>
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
            <li class="page-item"><a class="page-link" href="<?= e(qstr(['trang' => $trang - 1])) ?>">‹ Trước</a></li>
          <?php endif; ?>
          <?php for ($i = max(1, $trang - 2); $i <= min($tongTrang, $trang + 2); $i++): ?>
            <li class="page-item <?= $i === $trang ? 'active' : '' ?>">
              <a class="page-link" href="<?= e(qstr(['trang' => $i])) ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
          <?php if ($trang < $tongTrang): ?>
            <li class="page-item"><a class="page-link" href="<?= e(qstr(['trang' => $trang + 1])) ?>">Sau ›</a></li>
          <?php endif; ?>
        </ul>
      </nav>
      <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
const mapPoints = <?= json_encode(array_map(fn($p) => [
  'id'=>(int)$p['id'],'ten'=>$p['ten'],'ten_khu_vuc'=>$p['ten_khu_vuc'],
  'ten_loai_hinh'=>$p['ten_loai_hinh'],'gia_tu'=>(int)$p['gia_tu'],
  'lat'=>(float)$p['lat'],'lon'=>(float)$p['lon'],
], $markers), JSON_HEX_TAG|JSON_HEX_AMP) ?>;

document.getElementById('toggle-map-btn').addEventListener('click', function() {
  const wrap = document.getElementById('search-map-wrap');
  if (wrap.style.display === 'none') {
    wrap.style.display = '';
    initMap('search-map', mapPoints, 10.2397, 105.9571, 11);
    this.innerHTML = '<i class="bi bi-grid me-1"></i>Danh sách';
  } else {
    wrap.style.display = 'none';
    this.innerHTML = '<i class="bi bi-map me-1"></i>Bản đồ';
  }
});
</script>

<?php require APP . '/views/layouts/footer.php'; ?>
