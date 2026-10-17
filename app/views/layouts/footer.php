<!-- Footer -->
<footer class="footer bg-dark text-white pt-5 pb-3 mt-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <h5 class="fw-bold"><i class="bi bi-building me-1 text-warning"></i>KháchSạn VĩnhLong</h5>
        <p class="text-white-50 small">Hệ thống hỗ trợ tìm kiếm và gợi ý khách sạn, homestay, resort trên địa bàn tỉnh Vĩnh Long. Đề tài đồ án chuyên ngành CNTT.</p>
        <div class="d-flex gap-3 mt-2">
          <i class="bi bi-geo-alt-fill text-warning"></i>
          <span class="small text-white-50">Tỉnh Vĩnh Long, Đồng bằng sông Cửu Long</span>
        </div>
      </div>
      <div class="col-lg-2">
        <h6 class="fw-semibold mb-3">Khu vực</h6>
        <ul class="list-unstyled small text-white-50 footer-links">
          <li><a href="<?= e(BASE_URL) ?>/index.php?page=search&khu_vuc=1">TP. Vĩnh Long</a></li>
          <li><a href="<?= e(BASE_URL) ?>/index.php?page=search&khu_vuc=2">Long Hồ</a></li>
          <li><a href="<?= e(BASE_URL) ?>/index.php?page=search&khu_vuc=3">Mang Thít</a></li>
          <li><a href="<?= e(BASE_URL) ?>/index.php?page=search&khu_vuc=4">Bình Minh</a></li>
        </ul>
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
      <div class="col-lg-4">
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
      &copy; <?= date('Y') ?> KháchSạn VĩnhLong &mdash; Đồ án chuyên ngành, Khoa CNTT
    </p>
  </div>
</footer>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- JS riêng -->
<script src="assets/js/app.js?v=2"></script>
</body>
</html>
