<?php require APP . '/views/admin/_layout_open.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="fw-bold mb-0"><i class="bi bi-building me-2 text-primary"></i>Quản lý khách sạn</h2>
  <a class="btn btn-primary fw-semibold" href="<?= e(app_url('/index.php?page=admin_hotel&new=1')) ?>">
    <i class="bi bi-plus-lg me-1"></i>Thêm khách sạn
  </a>
</div>

<div class="alert alert-info small mb-3" role="note">
  <i class="bi bi-info-circle me-1"></i>
  Trạng thái “Hiển thị” chỉ cho biết cơ sở đang được công khai, không xác nhận độ chính xác của thông tin. Vui lòng kiểm tra thông tin trước khi duy trì hoặc bật công khai.
</div>

<div class="bg-white rounded-3 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:40px">#</th>
          <th>Tên khách sạn</th>
          <th>Khu vực</th>
          <th>Loại hình</th>
          <th>Giá từ</th>
          <th>Trạng thái</th>
          <th style="width:160px">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($khachSan as $ks): ?>
        <tr>
          <td class="text-muted small"><?= (int)$ks['id'] ?></td>
          <td>
            <div class="fw-semibold"><?= e($ks['ten']) ?></div>
            <div class="small text-muted"><?= e(mb_substr($ks['dia_chi'], 0, 60)) ?></div>
          </td>
          <td><span class="area-badge"><?= e($ks['ten_khu_vuc']) ?></span></td>
          <td><?= e($ks['ten_loai_hinh']) ?></td>
          <td><div class="fw-semibold text-primary"><?= vnd((int)$ks['gia_tu']) ?></div><small class="text-muted">Giá <?= ($ks['gia_trang_thai'] ?? '') === 'da_xac_minh' ? 'đã xác minh' : 'chờ xác minh' ?></small></td>
          <td>
            <?= $ks['hien_thi']
              ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Đang công khai</span>'
              : '<span class="badge bg-secondary-subtle text-secondary border">Đang ẩn — cần kiểm tra</span>' ?>
          </td>
          <td>
            <div class="d-flex gap-1">
              <a href="<?= e(BASE_URL) ?>/index.php?page=hotel&id=<?= (int)$ks['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Xem"><i class="bi bi-eye"></i></a>
              <a href="<?= e(BASE_URL) ?>/index.php?page=admin_hotel&edit=<?= (int)$ks['id'] ?>" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>
              <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_hotel" onsubmit="return confirm('Xác nhận thay đổi trạng thái?')">
                <?= csrf_field() ?>
                <input type="hidden" name="act" value="toggle">
                <input type="hidden" name="id" value="<?= (int)$ks['id'] ?>">
                <input type="hidden" name="hien_thi" value="<?= (int)$ks['hien_thi'] ?>">
                <button class="btn btn-sm <?= $ks['hien_thi'] ? 'btn-outline-warning' : 'btn-outline-success' ?>" title="<?= $ks['hien_thi'] ? 'Ẩn' : 'Hiện' ?>">
                  <i class="bi bi-<?= $ks['hien_thi'] ? 'eye-slash' : 'eye' ?>"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if (!empty($tongTrang) && $tongTrang > 1): ?>
  <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div class="text-muted small">Trang <?= (int)$trang ?> / <?= (int)$tongTrang ?> (Tổng: <?= (int)$tongSo ?> cơ sở)</div>
    <ul class="pagination pagination-sm mb-0">
      <?php for ($i = 1; $i <= $tongTrang; $i++): ?>
        <li class="page-item <?= $i === (int)$trang ? 'active' : '' ?>">
          <a class="page-link" href="<?= e(BASE_URL) ?>/index.php?page=admin_hotel&trang=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </div>
  <?php endif; ?>
</div>

<?php if ($editData): ?>
<section class="bg-white rounded-3 shadow-sm p-3 p-md-4 mt-4">
  <h3 class="h5 fw-bold">Điểm đánh giá Google · <?= e($editData['ten']) ?></h3>
  <p class="small text-muted">Nhập điểm trung bình từ hồ sơ Google đúng tên, địa chỉ và điện thoại. Điểm này tách biệt với hạng sao được công nhận và đánh giá trên website.</p>
  <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_hotel" class="row g-3">
    <?= csrf_field() ?><input type="hidden" name="act" value="google_rating"><input type="hidden" name="id" value="<?= (int)$editData['id'] ?>">
    <div class="col-md-2"><label class="form-label small" for="google-score">Điểm /5</label><input class="form-control" id="google-score" type="number" min="1" max="5" step="0.1" name="google_rating" value="<?= e($editData['google_rating'] ?? '') ?>"></div>
    <div class="col-md-2"><label class="form-label small" for="google-count">Số đánh giá</label><input class="form-control" id="google-count" type="number" min="1" name="google_review_count" value="<?= e($editData['google_review_count'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label small" for="google-source">Link hồ sơ Google</label><input class="form-control" id="google-source" type="url" name="google_source_url" value="<?= e($editData['google_source_url'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label small" for="google-date">Thời điểm đối chiếu</label><input class="form-control" id="google-date" type="datetime-local" name="google_checked_at" max="<?= date('Y-m-d\TH:i') ?>" value="<?= !empty($editData['google_checked_at']) ? date('Y-m-d\TH:i', strtotime($editData['google_checked_at'])) : date('Y-m-d\TH:i') ?>"></div>
    <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="google_identity_verified" id="google-identity"><label class="form-check-label small" for="google-identity">Đã đối chiếu tên, địa chỉ và điện thoại trên Google với cơ sở này</label></div></div>
    <div class="col-12 d-flex gap-2 flex-wrap"><button class="btn btn-primary btn-sm">Lưu điểm Google</button><button class="btn btn-outline-danger btn-sm" name="google_clear" value="1" formnovalidate>Gỡ điểm Google</button><a class="btn btn-outline-secondary btn-sm" href="<?= e(external_photo_link($editData['ten'], $editData['dia_chi'])) ?>" target="_blank" rel="noopener noreferrer">Tra cứu trên Google Maps</a></div>
  </form>
</section>
<section class="bg-white rounded-3 shadow-sm p-3 p-md-4 mt-4" aria-labelledby="gallery-admin-heading">
  <h3 id="gallery-admin-heading" class="h5 fw-bold">Ảnh thư viện · <?= e($editData['ten']) ?></h3>
  <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_hotel" class="row g-2 align-items-end mb-4">
    <?= csrf_field() ?><input type="hidden" name="act" value="photo_add"><input type="hidden" name="id" value="<?= (int)$editData['id'] ?>">
    <div class="col-md-4"><label class="form-label small">URL ảnh hoặc đường dẫn assets</label><input class="form-control" name="photo_path" required></div>
    <div class="col-md-3"><label class="form-label small">Văn bản thay thế</label><input class="form-control" name="photo_alt"></div>
    <div class="col-md-3"><label class="form-label small">URL nguồn</label><input class="form-control" type="url" name="photo_source"></div>
    <div class="col-md-2"><label class="form-label small">Quyền sử dụng</label><input class="form-control" name="photo_rights"></div>
    <div class="col-12"><button class="btn btn-outline-primary btn-sm">Thêm ảnh chờ xác minh</button></div>
  </form>
  <?php if (!$editGallery): ?><p class="text-muted small">Chưa có ảnh thư viện.</p><?php endif; ?>
  <?php foreach ($editGallery as $photo): ?>
  <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_hotel" class="border-top py-3 row g-2 align-items-end">
    <?= csrf_field() ?><input type="hidden" name="act" value="photo_status"><input type="hidden" name="id" value="<?= (int)$editData['id'] ?>"><input type="hidden" name="photo_id" value="<?= (int)$photo['id'] ?>">
    <div class="col-md-2"><img src="<?= e(optimized_image_url($photo['duong_dan'], 220, 140)) ?>" alt="<?= e($photo['alt_text'] ?: 'Ảnh ứng viên') ?>" class="img-fluid rounded" loading="lazy"></div>
    <div class="col-md-3 small text-break"><?= e($photo['duong_dan']) ?><div class="text-muted">Trạng thái: <?= e($photo['trang_thai']) ?></div></div>
    <div class="col-md-2"><label class="form-label small">URL nguồn</label><input class="form-control" type="url" name="photo_source" value="<?= e($photo['nguon_anh'] ?? '') ?>"></div>
    <div class="col-md-2"><label class="form-label small">Quyền sử dụng</label><input class="form-control" name="photo_rights" value="<?= e($photo['quyen_su_dung'] ?? '') ?>"></div>
    <div class="col-md-2"><label class="form-label small">Trạng thái</label><select class="form-select" name="photo_status"><option value="chua_xac_minh" <?= $photo['trang_thai'] === 'chua_xac_minh' ? 'selected' : '' ?>>Chờ xác minh</option><option value="da_xac_minh" <?= $photo['trang_thai'] === 'da_xac_minh' ? 'selected' : '' ?>>Đã xác minh</option><option value="tu_choi" <?= $photo['trang_thai'] === 'tu_choi' ? 'selected' : '' ?>>Từ chối</option></select></div>
    <div class="col-md-1"><button class="btn btn-sm btn-primary">Lưu</button></div>
  </form>
  <?php endforeach; ?>
</section>
<?php endif; ?>

<!-- Modal thêm / sửa -->
<div class="modal fade" id="modalKS" tabindex="-1" aria-labelledby="hotel-form-title" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_hotel">
        <?= csrf_field() ?>
        <input type="hidden" name="act" value="<?= $editData ? 'capnhat' : 'them' ?>">
        <?php if ($editData): ?>
          <input type="hidden" name="id" value="<?= (int)$editData['id'] ?>">
        <?php endif; ?>
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="hotel-form-title"><?= $editData ? 'Sửa thông tin nơi lưu trú' : 'Thêm nơi lưu trú' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng biểu mẫu"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-semibold">Tên cơ sở lưu trú <span class="text-danger">*</span></label>
              <input type="text" name="ten" class="form-control" required value="<?= e($editData['ten'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Khu vực <span class="text-danger">*</span></label>
              <select name="khu_vuc_id" class="form-select" required>
                <?php foreach ($khuVuc as $kv): ?>
                  <option value="<?= $kv['id'] ?>" <?= ($editData['khu_vuc_id'] ?? 0) == $kv['id'] ? 'selected':'' ?>><?= e($kv['ten']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Loại hình <span class="text-danger">*</span></label>
              <select name="loai_hinh_id" class="form-select" required>
                <?php foreach ($loaiHinh as $lh): ?>
                  <option value="<?= $lh['id'] ?>" <?= ($editData['loai_hinh_id'] ?? 0) == $lh['id'] ? 'selected':'' ?>><?= e($lh['icon']) ?> <?= e($lh['ten']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="hotel-price">Giá tham khảo (đ/đêm)</label>
              <input id="hotel-price" type="number" name="gia_tu" class="form-control" required min="0" aria-describedby="hotel-price-help" value="<?= (int)($editData['gia_tu'] ?? 0) ?>">
              <div class="form-text" id="hotel-price-help">Nhập 0 nếu chưa có thông tin giá.</div>
              <label class="form-label small mt-2" for="hotel-price-source">Đường dẫn nguồn giá</label>
              <input id="hotel-price-source" type="url" name="gia_nguon" class="form-control" placeholder="https://..." value="<?= e($editData['gia_nguon'] ?? '') ?>">
              <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="gia_da_xac_minh" id="price-verified" <?= ($editData['gia_trang_thai'] ?? '') === 'da_xac_minh' ? 'checked' : '' ?>><label class="form-check-label small" for="price-verified">Giá đã được đối chiếu với nguồn</label></div>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="hotel-stars">Hạng sao (0–5)</label>
              <input id="hotel-stars" type="number" name="so_sao" class="form-control" min="0" max="5" aria-describedby="hotel-stars-help" value="<?= (int)($editData['so_sao'] ?? 0) ?>">
              <div class="form-text" id="hotel-stars-help">Nhập 0 nếu chưa được xếp hạng. Đây không phải điểm đánh giá Google.</div>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Địa chỉ <span class="text-danger">*</span></label>
              <input type="text" name="dia_chi" class="form-control" required value="<?= e($editData['dia_chi'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Vĩ độ (Latitude)</label>
              <input type="number" name="lat" step="0.0000001" class="form-control" value="<?= e($editData['lat'] ?? '') ?>" placeholder="10.2537">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Kinh độ (Longitude)</label>
              <input type="number" name="lon" step="0.0000001" class="form-control" value="<?= e($editData['lon'] ?? '') ?>" placeholder="105.9722">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Nguồn tọa độ</label>
              <input type="url" name="toa_do_nguon" class="form-control" value="<?= e($editData['toa_do_nguon'] ?? '') ?>" placeholder="URL bản đồ hoặc hồ sơ vị trí">
              <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="toa_do_da_xac_minh" id="coordinates-verified" <?= ($editData['toa_do_trang_thai'] ?? '') === 'da_xac_minh' ? 'checked' : '' ?>><label class="form-check-label small" for="coordinates-verified">Tọa độ đã đối chiếu trực tiếp</label></div>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Mô tả</label>
              <textarea name="mo_ta" class="form-control" rows="4"><?= e($editData['mo_ta'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Đường dẫn nguồn thông tin</label>
              <input type="text" name="thong_tin_nguon" class="form-control" value="<?= e($editData['thong_tin_nguon'] ?? '') ?>" placeholder="https://...">
              <div class="form-text">Nếu có nhiều đường dẫn, ngăn cách bằng dấu |.</div>
              <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="thong_tin_da_xac_minh" id="info-verified" <?= ($editData['thong_tin_trang_thai'] ?? '') === 'da_xac_minh' ? 'checked' : '' ?>><label class="form-check-label small" for="info-verified">Đã đối chiếu tên, địa chỉ, mô tả và liên hệ với nguồn</label></div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Điện thoại</label>
              <input type="text" name="dien_thoai" class="form-control" value="<?= e($editData['dien_thoai'] ?? '') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="email" class="form-control" value="<?= e($editData['email'] ?? '') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Website</label>
              <input type="url" name="website" class="form-control" value="<?= e($editData['website'] ?? '') ?>">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Hình ảnh chính (URL hoặc đường dẫn assets/...)</label>
              <input type="text" name="hinh_chinh" class="form-control" value="<?= e($editData['hinh_chinh'] ?? '') ?>" placeholder="https://... hoặc assets/hotels/...">
              <div class="row g-2 mt-1">
                <div class="col-md-6"><input type="url" name="hinh_chinh_nguon" class="form-control" placeholder="URL nguồn ảnh" value="<?= e($editData['hinh_chinh_nguon'] ?? '') ?>"></div>
                <div class="col-md-6"><input type="text" name="hinh_chinh_quyen" class="form-control" placeholder="Quyền sử dụng / giấy phép" value="<?= e($editData['hinh_chinh_quyen'] ?? '') ?>"></div>
              </div>
              <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="hinh_chinh_da_xac_minh" id="main-photo-verified" <?= ($editData['hinh_chinh_trang_thai'] ?? '') === 'da_xac_minh' ? 'checked' : '' ?>><label class="form-check-label small" for="main-photo-verified">Ảnh khớp với cơ sở và được phép sử dụng</label></div>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Tiện ích</label>
              <div class="row g-2 hotel-amenities">
                <?php foreach ($tienIch as $ti): ?>
                <div class="col-6 col-md-4">
                  <div class="hotel-amenity">
                    <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="tien_ich[]" value="<?= $ti['id'] ?>"
                      id="ati<?= $ti['id'] ?>" <?= in_array($ti['id'], $editTienIch) ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="ati<?= $ti['id'] ?>"><?= e($ti['icon']) ?> <?= e($ti['ten']) ?></label>
                    </div>
                    <div class="form-check hotel-amenity__verified"><input class="form-check-input" type="checkbox" name="tien_ich_da_xac_minh[]" value="<?= $ti['id'] ?>" id="ati-v<?= $ti['id'] ?>" <?= in_array((int)$ti['id'], $editTienIchVerified, true) ? 'checked' : '' ?>><label class="form-check-label small" for="ati-v<?= $ti['id'] ?>">Đã xác minh tiện ích</label></div>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
              <label class="form-label small mt-2" for="hotel-amenity-source">Đường dẫn nguồn xác minh tiện ích</label>
              <input id="hotel-amenity-source" type="url" name="tien_ich_nguon" class="form-control form-control-sm" placeholder="https://...">
            </div>
            <div class="col-12">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="hien_thi" id="ht" <?= ($editData['hien_thi'] ?? 0) ? 'checked' : '' ?>>
                <label class="form-check-label fw-semibold" for="ht">Công khai ngay sau khi lưu</label>
              </div>
              <div class="form-text">Bỏ chọn để lưu ở trạng thái ẩn. Kiểm tra thông tin trước khi công khai.</div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
          <button type="submit" class="btn btn-primary fw-bold"><i class="bi bi-save me-1"></i>Lưu khách sạn</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if (($editData && ($_GET['panel'] ?? '') !== 'media') || ($_GET['new'] ?? '') === '1'): ?>
<script>document.addEventListener('DOMContentLoaded',()=>new bootstrap.Modal(document.getElementById('modalKS')).show())</script>
<?php endif; ?>

<?php require APP . '/views/admin/_layout_close.php'; ?>
