<?php http_response_code(403); $pageTitle = '403 – Không có quyền'; require APP . '/views/layouts/header.php'; ?>
<div class="container text-center py-5 my-5">
  <i class="bi bi-shield-exclamation text-danger" style="font-size:5rem"></i>
  <h1 class="fw-bold mt-3">403</h1>
  <p class="text-muted fs-5">Bạn không có quyền truy cập trang này.</p>
  <a href="<?= e(BASE_URL) ?>/index.php" class="btn btn-primary mt-2"><i class="bi bi-house me-1"></i>Về trang chủ</a>
</div>
<?php require APP . '/views/layouts/footer.php'; ?>
