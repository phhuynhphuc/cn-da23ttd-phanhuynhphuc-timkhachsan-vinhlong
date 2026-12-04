<?php $pageTitle = 'Gợi ý khách sạn'; require APP . '/views/layouts/header.php'; ?>
<script defer src="<?= e(BASE_URL) ?>/assets/js/destination-explorer.js?v=5" data-app-name="<?= e(APP_NAME) ?>"></script>
<main>
  <section class="province-hero" aria-labelledby="province-title">
    <img class="province-hero__image" src="assets/destinations/hero-garden-house.webp" alt="Ngôi nhà gỗ giữa vườn cây trái bên dòng kênh miền Tây" fetchpriority="high">
    <div class="province-hero__shade"></div>
    <div class="container province-hero__content">
      <h1 id="province-title">Gợi ý khách sạn<br><em>ở miền Tây</em></h1>
      <p>Tìm khách sạn, homestay và resort tại Vĩnh Long, Trà Vinh, Bến Tre.</p>
      <div class="province-hero__actions"><a class="btn btn-primary" href="#stays">Xem gợi ý <i class="bi bi-arrow-down ms-2"></i></a><a class="province-hero__map" href="#destinations">Chọn theo điểm đến</a></div>
    </div>
    <div class="province-hero__bottom container"><span><i class="bi bi-geo-alt me-2"></i>Nếp nhà miệt vườn · Miền Tây</span></div>
  </section>
  <section class="province-intro-scene" aria-labelledby="province-intro-title"><div class="province-intro container">
    <div><h2 id="province-intro-title">Ở đâu gần<br><em>điểm bạn muốn ghé?</em></h2></div>
    <div class="province-intro__text"><p>Chọn một điểm trên bản đồ để xem nơi lưu trú xếp theo khoảng cách.</p><a href="#destination-map">Chọn trên bản đồ <i class="bi bi-arrow-down ms-2"></i></a>
    <form class="stay-finder" method="get" action="<?= e(BASE_URL) ?>/index.php" role="search">
      <input type="hidden" name="page" value="search">
      <label for="stay-query">Tên hoặc địa chỉ</label>
      <div>
        <input id="stay-query" name="q" type="search" placeholder="Ví dụ: Khách sạn Hoa Dừa">
        <button class="btn btn-primary">Tìm khách sạn</button>
      </div>
    </form>
    </div>
  </div></section>
  <section class="province-destinations" id="destinations" aria-labelledby="destination-heading">
    <div class="container">
      <div class="province-section-heading"><h2 id="destination-heading">Điểm du lịch</h2></div>
      <div class="destination-grid">
        <?php foreach ($destinations as $place): ?>
        <article class="place-card">
          <a class="place-card__photo" href="<?= e(BASE_URL) ?>/index.php?page=explore&diem_den=<?= e($place['id']) ?>"><?php if ($place['image']): ?><img src="<?= e($place['image']) ?>" alt="<?= e($place['alt']) ?>" loading="lazy"><?php else: ?><span class="destination-photo-pending"><i class="bi bi-<?= e($place['icon']) ?>" aria-hidden="true"></i><span><?= e($place['region']) ?></span><small>Ảnh điểm đến đang cập nhật</small></span><?php endif; ?><span class="place-card__number"><?= e($place['number']) ?></span><span class="place-card__arrow"><i class="bi bi-arrow-up-right"></i></span></a>
          <div class="place-card__body"><p class="place-card__category"><?= e($place['category']) ?><?php if (isset($place['region'])): ?> · <?= e($place['region']) ?><?php endif; ?></p><h3><a href="<?= e(BASE_URL) ?>/index.php?page=explore&diem_den=<?= e($place['id']) ?>"><?= e($place['name']) ?></a></h3><p><?= e($place['intro']) ?></p><a class="place-card__stay" href="<?= e(BASE_URL) ?>/index.php?page=search&diem_den=<?= e($place['id']) ?>"><i class="bi bi-buildings me-2"></i>Xem khách sạn gần đây <i class="bi bi-arrow-right ms-1"></i></a></div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <section class="province-map-section container" id="destination-map" aria-labelledby="home-explore-heading">
    <div class="province-section-heading"><h2 id="home-explore-heading">Bản đồ điểm đến</h2></div>
    <?php $deferDestinationMap = true; require APP . '/views/home/_destination_map.php'; ?>
  </section>
  <div class="container" id="stays">
    <?php require APP . '/views/home/_nearby_stays.php'; ?>
  </div>
  <section class="province-callout container"><i class="bi bi-compass" aria-hidden="true"></i><div><h2>Lọc theo nhu cầu</h2><p>Chọn khu vực, loại hình và tiện ích bạn cần.</p></div><a class="btn btn-primary" href="<?= e(BASE_URL) ?>/index.php?page=search">Tìm khách sạn <i class="bi bi-arrow-right ms-2"></i></a></section>
  <?php require APP . '/views/home/_destination_credits.php'; ?>
</main>
<?php require APP . '/views/layouts/footer.php'; ?>
