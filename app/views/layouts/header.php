<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<base href="<?= e(BASE_URL) ?>/">
<link rel="icon" href="data:,">
<title><?= e($pageTitle ?? 'Tìm khách sạn') ?> – KháchSạn Vĩnh Long</title>

<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/layout-fallback.css?v=2">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- Leaflet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<!-- CSS riêng -->
<link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= e(BASE_URL) ?>/index.php">
      <i class="bi bi-building text-primary me-1"></i>
      <span class="text-primary">KháchSạn</span><span class="text-warning">VĩnhLong</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/index.php"><i class="bi bi-house me-1"></i>Trang chủ</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/index.php?page=search"><i class="bi bi-search me-1"></i>Tìm khách sạn</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <?php if (auth()): ?>
          <?php if (auth()['vai_tro'] === 'admin'): ?>
            <a href="<?= e(BASE_URL) ?>/index.php?page=admin" class="btn btn-sm btn-outline-danger">
              <i class="bi bi-gear me-1"></i>Quản trị
            </a>
          <?php endif; ?>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i><?= e(auth()['ho_ten']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=logout">
                  <?= csrf_field() ?>
                  <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</button>
                </form>
              </li>
            </ul>
          </div>
        <?php else: ?>
          <a href="<?= e(BASE_URL) ?>/index.php?page=login" class="btn btn-sm btn-outline-primary">Đăng nhập</a>
          <a href="<?= e(BASE_URL) ?>/index.php?page=register" class="btn btn-sm btn-primary">Đăng ký</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Flash -->
<?php if ($msg = flash('success')): ?>
<div class="alert alert-success alert-dismissible fade show m-0 rounded-0" role="status">
  <div class="container"><i class="bi bi-check-circle me-2"></i><?= e($msg) ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
</div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
<div class="alert alert-danger alert-dismissible fade show m-0 rounded-0" role="alert">
  <div class="container"><i class="bi bi-exclamation-circle me-2"></i><?= e($msg) ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
</div>
<?php endif; ?>
