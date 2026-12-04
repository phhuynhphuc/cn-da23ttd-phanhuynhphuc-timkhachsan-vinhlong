<?php
$pageTitle = 'Tài khoản của tôi';
require APP . '/views/layouts/header.php';
?>

<div class="container py-5">
  <div class="row g-4 justify-content-center">
    <div class="col-lg-4">
      <div class="bg-white rounded-3 shadow-sm p-4 text-center">
        <div class="mb-3">
          <i class="bi bi-person-circle fs-1 text-primary"></i>
        </div>
        <h4 class="fw-bold mb-1"><?= e($user['ho_ten']) ?></h4>
        <p class="text-muted small mb-3"><?= e($user['email']) ?></p>
        <span class="badge <?= $user['vai_tro'] === 'admin' ? 'bg-danger' : 'bg-primary-subtle text-primary border border-primary-subtle' ?> px-3 py-2">
          <?= $user['vai_tro'] === 'admin' ? 'Quản trị viên' : 'Thành viên' ?>
        </span>
        <?php if ($account && !$account['tai_khoan_mau']): ?>
          <div class="border-top mt-3 pt-3">
            <?php $noticePage = 'profile'; require APP . '/views/auth/_recovery_notice.php'; ?>
            <?php if ($account['so_dien_thoai']): ?>
              <p class="small text-muted mb-0">Số điện thoại khôi phục đã xác minh<br><?= e($account['so_dien_thoai']) ?></p>
            <?php else: ?>
              <a href="<?= e(app_url('/index.php?page=recovery_phone')) ?>">Xác minh số điện thoại khôi phục</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="bg-white rounded-3 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h4 class="fw-bold mb-0">
            <i class="bi bi-chat-left-text me-2 text-success"></i>Đánh giá của tôi
          </h4>
          <span class="badge bg-light text-dark border"><?= count($myReviews) ?> đánh giá</span>
        </div>

        <?php if (empty($myReviews)): ?>
          <div class="text-center py-4 text-muted">
            <i class="bi bi-chat-square-dots fs-2 d-block mb-2 text-secondary"></i>
            <p>Bạn chưa gửi đánh giá nào.</p>
            <a href="<?= e(BASE_URL) ?>/index.php?page=search" class="btn btn-sm btn-outline-primary">
              Khám phá khách sạn để đánh giá
            </a>
          </div>
        <?php else: ?>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($myReviews as $rev): ?>
            <div class="border rounded-3 p-3">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                  <a href="<?= e(BASE_URL) ?>/index.php?page=hotel&id=<?= (int)$rev['khach_san_id'] ?>" class="fw-bold text-decoration-none">
                    <?= e($rev['ten_ks']) ?>
                  </a>
                  <div class="text-warning small mt-1">
                    <?= str_repeat('★', (int)$rev['diem']) ?><span class="text-muted"><?= str_repeat('☆', 5 - (int)$rev['diem']) ?></span>
                  </div>
                </div>
                <div>
                  <?php
                  $stt = match($rev['trang_thai']) {
                    'da_duyet' => ['success', 'Đã duyệt'],
                    'an' => ['secondary', 'Đã ẩn'],
                    default => ['warning', 'Chờ duyệt'],
                  };
                  ?>
                  <span class="badge bg-<?= $stt[0] ?>-subtle text-<?= $stt[0] ?> border border-<?= $stt[0] ?>-subtle small">
                    <?= $stt[1] ?>
                  </span>
                </div>
              </div>
              <p class="mb-1 text-secondary small lh-base"><?= nl2br(e($rev['noi_dung'])) ?></p>
              <div class="text-muted small text-end" style="font-size: 0.78rem;">
                <?= date('d/m/Y H:i', strtotime($rev['created_at'])) ?>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require APP . '/views/layouts/footer.php'; ?>
