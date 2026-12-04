<?php $pageTitle = 'Khám phá ' . $selectedPlace['name']; require APP . '/views/layouts/header.php'; ?>
<script defer src="<?= e(BASE_URL) ?>/assets/js/destination-explorer.js?v=5" data-app-name="<?= e(APP_NAME) ?>"></script>
<main class="explore-page container">
  <nav class="search-breadcrumb" aria-label="Điều hướng"><a href="<?= e(BASE_URL) ?>/index.php">Trang chủ</a><span>/</span><span>Khám phá miền Tây</span></nav>
  <div class="province-section-heading"><div><p class="journey-eyebrow">MỘT ĐIỂM ĐẾN, MỘT HÀNH TRÌNH MỚI</p><h1>Khám phá miền Tây</h1></div><a class="btn btn-outline-primary" href="<?= e(BASE_URL) ?>/index.php#destinations">Tất cả điểm đến</a></div>
  <?php require APP . '/views/home/_explore_content.php'; ?>
  <?php require APP . '/views/home/_destination_credits.php'; ?>
</main>
<?php require APP . '/views/layouts/footer.php'; ?>
