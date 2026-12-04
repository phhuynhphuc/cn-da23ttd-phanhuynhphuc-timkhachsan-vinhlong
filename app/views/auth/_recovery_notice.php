<?php $notice = $_SESSION['recovery_notice'] ?? null; ?>
<?php if ($notice && $notice['page'] === $noticePage): ?>
  <?php unset($_SESSION['recovery_notice']); ?>
  <div class="alert alert-<?= e($notice['type']) ?> small" role="status"><?= e($notice['message']) ?></div>
<?php endif; ?>
