<?php
$pageTitle = 'Quản trị';
require APP . '/views/layouts/header.php';
$currentPage = $_GET['page'] ?? 'admin';
?>
<div class="admin-layout d-flex" style="min-height:calc(100vh - 56px)">
<div class="admin-sidebar d-flex flex-column">
  <div class="sidebar-brand"><i class="bi bi-building me-2"></i>Admin Panel</div>
  <nav class="px-2 py-3 flex-grow-1">
    <a href="<?= e(BASE_URL) ?>/index.php?page=admin" class="nav-link mb-1 <?= $currentPage==='admin'?'active':'' ?>"><i class="bi bi-speedometer2 me-2"></i>Tổng quan</a>
    <a href="<?= e(BASE_URL) ?>/index.php?page=admin_hotel" class="nav-link mb-1 <?= $currentPage==='admin_hotel'?'active':'' ?>"><i class="bi bi-building me-2"></i>Khách sạn</a>
    <a href="<?= e(BASE_URL) ?>/index.php?page=admin_reviews" class="nav-link mb-1 <?= $currentPage==='admin_reviews'?'active':'' ?>"><i class="bi bi-star me-2"></i>Đánh giá</a>
    <a href="<?= e(BASE_URL) ?>/index.php?page=admin_users" class="nav-link mb-1 <?= $currentPage==='admin_users'?'active':'' ?>"><i class="bi bi-people me-2"></i>Người dùng</a>
  </nav>
  <div class="px-3 pb-3 border-top border-secondary pt-3">
    <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=logout"><?= csrf_field() ?>
      <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-left me-1"></i>Đăng xuất</button>
    </form>
  </div>
</div>
<div class="admin-content flex-grow-1">
<?php if ($msg = flash('success')): ?>
  <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?= e($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-circle me-2"></i><?= e($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
