<?php http_response_code(404); $pageTitle = '404 – Không tìm thấy'; require APP . '/views/layouts/header.php'; ?>
<div class="container text-center py-5 my-5">
  <i class="bi bi-search text-muted" style="font-size:5rem"></i>
  <h1 class="fw-bold mt-3">404</h1>
  <p class="text-muted fs-5">Trang bạn tìm kiếm không tồn tại.</p>
  <a href="<?= e(BASE_URL) ?>/index.php" class="btn btn-primary mt-2"><i class="bi bi-house me-1"></i>Về trang chủ</a>
</div>
<?php require APP . '/views/layouts/footer.php'; ?>
