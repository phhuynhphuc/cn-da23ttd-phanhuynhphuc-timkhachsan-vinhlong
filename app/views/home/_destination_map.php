<?php $selected = $selectedPlace; $isHotelMap = $isHotelMap ?? false; ?>
<div class="destination-explorer" data-destination-name="<?= e($selected['name']) ?>">
  <div class="destination-explorer__map">
    <?php if ($deferDestinationMap ?? false): ?>
      <a href="<?= e(BASE_URL) ?>/index.php?page=explore&amp;diem_den=<?= e($selected['id']) ?><?= $isHotelMap ? '&amp;lop=khach-san' : '' ?>" class="btn btn-primary destination-explorer__load-map">Hi&#7875;n th&#7883; b&#7843;n &#273;&#7891;</a>
      <template><iframe src="<?= e(DestinationCatalog::mapUrl($selected, true, $isHotelMap)) ?>" title="Bản đồ <?= e($selected['name']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></template>
    <?php else: ?>
      <iframe src="<?= e(DestinationCatalog::mapUrl($selected, true, $isHotelMap)) ?>" title="Bản đồ <?= e($selected['name']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    <?php endif; ?>
  </div>
  <div class="destination-explorer__toolbar" aria-label="Chọn nội dung bản đồ">
    <a class="<?= !$isHotelMap ? 'is-active' : '' ?>" href="<?= e(BASE_URL) ?>/index.php?page=explore&diem_den=<?= e($selected['id']) ?>"><i class="bi bi-compass"></i> Điểm đến</a>
    <a class="<?= $isHotelMap ? 'is-active' : '' ?>" href="<?= e(BASE_URL) ?>/index.php?page=explore&diem_den=<?= e($selected['id']) ?>&lop=khach-san"><i class="bi bi-buildings"></i> Khách sạn gần đây</a>
    <span><i class="bi bi-geo-alt-fill"></i> <?= e($selected['region'] ?? 'Vĩnh Long') ?></span>
  </div>
  <article class="destination-explorer__card">
    <?php if ($selected['image']): ?><img src="<?= e($selected['image']) ?>" alt="<?= e($selected['alt']) ?>" loading="lazy"><?php else: ?><div class="destination-photo-pending"><i class="bi bi-<?= e($selected['icon']) ?>" aria-hidden="true"></i><span><?= e($selected['name']) ?></span><small>Ảnh điểm đến đang cập nhật</small></div><?php endif; ?>
    <div class="destination-explorer__body"><span class="place-card__category"><?= e($selected['category']) ?></span><h3><?= e($selected['name']) ?></h3><p class="destination-explorer__location"><i class="bi bi-geo-alt me-1"></i><?= e($selected['area']) ?></p><p><?= e($selected['intro']) ?></p>
      <a class="btn btn-primary w-100" href="<?= e(BASE_URL) ?>/index.php?page=search&diem_den=<?= e($selected['id']) ?>"><i class="bi bi-buildings me-2"></i>Nơi nghỉ trong khu vực</a>
      <div class="destination-explorer__links"><a target="_blank" rel="noopener noreferrer" href="<?= e(DestinationCatalog::mapUrl($selected)) ?>">Mở Google Maps <i class="bi bi-box-arrow-up-right"></i></a><a target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/dir/?api=1&destination=<?= e(rawurlencode($selected['query'])) ?>">Chỉ đường <i class="bi bi-sign-turn-right"></i></a></div>
      <a class="destination-explorer__source" target="_blank" rel="noopener noreferrer" href="<?= e($selected['source']) ?>">Tìm hiểu điểm đến từ nguồn du lịch</a>
    </div>
  </article>
  <div class="destination-explorer__switcher" aria-label="Chọn điểm đến">
    <?php foreach ($destinations as $item): ?><a href="<?= e(BASE_URL) ?>/index.php?page=explore&diem_den=<?= e($item['id']) ?><?= $isHotelMap ? '&lop=khach-san' : '' ?>" class="<?= $selected['id'] === $item['id'] ? 'is-active' : '' ?>" <?= $selected['id'] === $item['id'] ? 'aria-current="true"' : '' ?>><i class="bi bi-<?= e($item['icon']) ?>"></i><?= e($item['name']) ?></a><?php endforeach; ?>
  </div>
</div>
<p class="destination-map-disclaimer">Danh sách điểm đến tại Vĩnh Long, Trà Vinh và Bến Tre. Google Maps cung cấp bản đồ, chỉ đường và kết quả lân cận; bạn có thể di chuyển bản đồ ra ngoài khu vực. Nếu bản đồ không tải, <a href="<?= e(DestinationCatalog::mapUrl($selected, false, $isHotelMap)) ?>" target="_blank" rel="noopener noreferrer">mở trực tiếp trên Google Maps</a>.</p>
