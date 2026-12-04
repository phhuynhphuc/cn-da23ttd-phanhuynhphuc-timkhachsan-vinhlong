<!-- Footer -->
<footer class="footer bg-dark text-white pt-5 pb-3 mt-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <h5 class="fw-bold"><i class="bi bi-building me-1 text-warning"></i><?= e(APP_NAME) ?></h5>
        <p class="text-white-50 small">Hệ thống hỗ trợ khám phá và tìm kiếm cơ sở lưu trú tại tỉnh Vĩnh Long mới. Danh sách chỉ hiển thị nơi lưu trú có dữ liệu; các mức giá cần được kiểm tra theo ngày đặt phòng.</p>
        <div class="d-flex gap-3 mt-2">
          <i class="bi bi-geo-alt-fill text-warning"></i>
          <span class="small text-white-50">Tỉnh Vĩnh Long</span>
        </div>
      </div>
      <div class="col-lg-2">
        <h6 class="fw-semibold mb-3">Loại hình</h6>
        <ul class="list-unstyled small text-white-50 footer-links">
          <li><a href="<?= e(BASE_URL) ?>/index.php?page=search&loai_hinh=1">Khách sạn</a></li>
          <li><a href="<?= e(BASE_URL) ?>/index.php?page=search&loai_hinh=2">Homestay</a></li>
          <li><a href="<?= e(BASE_URL) ?>/index.php?page=search&loai_hinh=3">Resort</a></li>
          <li><a href="<?= e(BASE_URL) ?>/index.php?page=search&loai_hinh=4">Nhà nghỉ</a></li>
        </ul>
      </div>
      <div class="col-lg-5">
        <h6 class="fw-semibold mb-3">Tìm kiếm nhanh</h6>
        <form action="<?= e(BASE_URL) ?>/index.php" method="get" class="d-flex gap-2">
          <input type="hidden" name="page" value="search">
          <input type="text" name="q" class="form-control form-control-sm" placeholder="Tên khách sạn, khu vực...">
          <button class="btn btn-warning btn-sm fw-semibold px-3">Tìm</button>
        </form>
        <p class="small text-white-50 mt-3 mb-0">Đề tài: Phan Huỳnh Phúc – MSSV 110123159</p>
      </div>
    </div>
    <hr class="border-secondary mt-4">
    <p class="text-center text-white-50 small mb-0">
      &copy; <?= date('Y') ?> <?= e(APP_NAME) ?> &mdash; Đồ án chuyên ngành, Khoa CNTT
    </p>
  </div>
</footer>

<?php if (!str_starts_with($page ?? '', 'admin')): ?>
<?php require_once APP . '/core/StayAdvisor.php'; ?>
<?php require_once APP . '/core/OpenAiStayChat.php'; ?>
<?php require APP . '/views/layouts/_stay_chat.php'; ?>
<script src="<?= e(app_url('/assets/js/stay-chat.js')) ?>?v=2" defer></script>
<?php endif; ?>

<!-- Bootstrap 5 JS -->
<script src="assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<!-- JS riêng -->
<script src="assets/js/app.js?v=6"></script>
<script src="assets/js/travel-theme.js?v=2"></script>
<script src="assets/js/hotel-media.js?v=1"></script>
</body>
</html>
