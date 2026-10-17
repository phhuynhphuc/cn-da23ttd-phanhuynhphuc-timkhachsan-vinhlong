<?php
$pageTitle = 'Trang chủ';
require APP . '/views/layouts/header.php';
?>

<!-- Hero -->
<section class="hero-section text-white">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <p class="text-warning fw-bold mb-1" style="letter-spacing:2px;font-size:.85rem">VĨNH LONG · ĐỒNG BẰNG SÔNG CỬU LONG</p>
        <h1 class="text-white mb-3">Tìm <span class="text-warning">chỗ nghỉ lý tưởng</span><br>tại Vĩnh Long</h1>
        <p class="text-white-75 mb-0">Khách sạn, homestay, resort – tất cả trên một nền tảng. Gợi ý phù hợp với nhu cầu của bạn.</p>
        <div class="d-flex gap-4 mt-3 hero-stats">
          <span class="text-white"><strong class="text-warning"><?= count($noiBat) ?>+</strong> cơ sở lưu trú</span>
          <span class="text-white"><strong class="text-warning">6</strong> khu vực</span>
          <span class="text-white"><strong class="text-warning">4</strong> loại hình</span>
        </div>
      </div>
      <div class="col-lg-6 mt-4 mt-lg-0">
        <div class="hero-search-box">
          <form action="<?= e(BASE_URL) ?>/index.php" method="get">
            <input type="hidden" name="page" value="search">
            <div class="row g-2">
              <div class="col-12">
                <div class="input-group">
                  <span class="input-group-text border-0 bg-light"><i class="bi bi-search text-primary"></i></span>
                  <input type="text" name="q" class="form-control border-0 bg-light ps-0" placeholder="Tên khách sạn, homestay, khu vực..." value="<?= e($_GET['q'] ?? '') ?>">
                </div>
              </div>
              <div class="col-6">
                <select name="khu_vuc" class="form-select">
                  <option value="">Tất cả khu vực</option>
                  <?php foreach ($khuVuc as $kv): ?>
                    <option value="<?= $kv['id'] ?>"><?= e($kv['ten']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-6">
                <select name="loai_hinh" class="form-select">
                  <option value="">Tất cả loại hình</option>
                  <?php foreach ($loaiHinh as $lh): ?>
                    <option value="<?= $lh['id'] ?>"><?= e($lh['icon']) ?> <?= e($lh['ten']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                  <i class="bi bi-search me-2"></i>Tìm kiếm khách sạn
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Danh mục nhanh -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="section-heading text-center">
      <span class="eyebrow">KHÁM PHÁ THEO PHONG CÁCH</span>
      <h2>Chọn loại hình lưu trú</h2>
    </div>
    <div class="row g-3 justify-content-center">
      <?php
      $cats = [
        ['icon'=>'🏨','name'=>'Khách sạn','id'=>1],
        ['icon'=>'🏡','name'=>'Homestay','id'=>2],
        ['icon'=>'🌴','name'=>'Resort','id'=>3],
        ['icon'=>'🛏️','name'=>'Nhà nghỉ','id'=>4],
      ];
      foreach ($cats as $c): ?>
      <div class="col-6 col-md-3">
        <a href="<?= e(BASE_URL) ?>/index.php?page=search&loai_hinh=<?= $c['id'] ?>" class="category-card">
          <div class="icon"><?= $c['icon'] ?></div>
          <div class="name"><?= $c['name'] ?></div>
          <div class="count">Xem ngay →</div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Khách sạn nổi bật -->
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end section-heading mb-3">
      <div>
        <span class="eyebrow">ĐƯỢC QUAN TÂM NHIỀU</span>
        <h2 class="mb-0">Cơ sở lưu trú nổi bật</h2>
      </div>
      <a href="<?= e(BASE_URL) ?>/index.php?page=search" class="btn btn-outline-primary btn-sm fw-semibold">Xem tất cả <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach ($noiBat as $ks): ?>
      <?php require APP . '/views/hotel/_card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Khu vực nổi bật -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="section-heading text-center">
      <span class="eyebrow">ĐỊA ĐIỂM ĐẾN</span>
      <h2>Khám phá khu vực Vĩnh Long</h2>
    </div>
    <div class="row g-3">
      <?php
      $areas = [
        ['id'=>1,'img'=>'https://images.unsplash.com/photo-1528360983277-13d401cdc186?w=600','desc'=>'Trung tâm ẩm thực, chợ nổi và dịch vụ'],
        ['id'=>2,'img'=>'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=600','desc'=>'Homestay vườn cây bên sông, cù lao An Bình'],
        ['id'=>3,'img'=>'https://images.unsplash.com/photo-1586611292717-f828b167408c?w=600','desc'=>'Làng gạch gốm trăm năm, du lịch sinh thái'],
        ['id'=>4,'img'=>'https://images.unsplash.com/photo-1444201983204-c43cbd584d93?w=600','desc'=>'Cầu Mỹ Thuận, ẩm thực miền Tây đặc sắc'],
      ];
      foreach ($areas as $i => $ar):
        $kv = $khuVuc[$i] ?? null;
        if (!$kv) continue;
      ?>
      <div class="col-6 col-lg-3">
        <a href="<?= e(BASE_URL) ?>/index.php?page=search&khu_vuc=<?= $kv['id'] ?>" class="destination-tile d-block text-decoration-none">
          <img src="<?= e($ar['img']) ?>" alt="<?= e($kv['ten']) ?>" class="destination-image" loading="lazy">
          <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background:linear-gradient(to top,rgba(0,0,0,.7),transparent)">
            <div class="text-white fw-bold"><?= e($kv['ten']) ?></div>
            <div class="text-white-50" style="font-size:.78rem"><?= e($ar['desc']) ?></div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Bản đồ -->
<section class="py-5">
  <div class="container">
    <div class="section-heading text-center">
      <span class="eyebrow">BẢN ĐỒ TƯƠNG TÁC</span>
      <h2>Vị trí các cơ sở lưu trú</h2>
      <p class="text-muted">Nhấn vào marker để xem thông tin và giá phòng</p>
    </div>
    <div class="map-section">
      <div id="main-map"></div>
    </div>
  </div>
</section>

<script>
const mapPoints = <?= json_encode(
  array_map(fn($p) => [
    'id'          => (int)$p['id'],
    'ten'         => $p['ten'],
    'ten_khu_vuc' => $p['ten_khu_vuc'],
    'ten_loai_hinh'=> $p['ten_loai_hinh'],
    'gia_tu'      => (int)$p['gia_tu'],
    'lat'         => (float)$p['lat'],
    'lon'         => (float)$p['lon'],
  ], $markers),
  JSON_HEX_TAG | JSON_HEX_AMP
) ?>;
document.addEventListener('DOMContentLoaded', () => initMap('main-map', mapPoints, 10.2397, 105.9571, 11));
</script>

<?php require APP . '/views/layouts/footer.php'; ?>
