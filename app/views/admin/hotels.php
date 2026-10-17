<?php require APP . '/views/admin/_layout_open.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="fw-bold mb-0"><i class="bi bi-building me-2 text-primary"></i>Quản lý khách sạn</h2>
  <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalKS">
    <i class="bi bi-plus-lg me-1"></i>Thêm khách sạn
  </button>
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
          <td class="fw-semibold text-primary"><?= vnd((int)$ks['gia_tu']) ?></td>
          <td>
            <?= $ks['hien_thi']
              ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Hiển thị</span>'
              : '<span class="badge bg-secondary-subtle text-secondary border">Đã ẩn</span>' ?>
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
</div>

<!-- Modal thêm / sửa -->
<div class="modal fade" id="modalKS" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form method="post" action="<?= e(BASE_URL) ?>/index.php?page=admin_hotel">
        <?= csrf_field() ?>
        <input type="hidden" name="act" value="<?= $editData ? 'capnhat' : 'them' ?>">
        <?php if ($editData): ?>
          <input type="hidden" name="id" value="<?= (int)$editData['id'] ?>">
        <?php endif; ?>
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><?= $editData ? 'Sửa khách sạn' : 'Thêm khách sạn mới' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
              <label class="form-label fw-semibold">Giá từ (đ/đêm) <span class="text-danger">*</span></label>
              <input type="number" name="gia_tu" class="form-control" required min="0" value="<?= (int)($editData['gia_tu'] ?? 0) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Số sao (0–5)</label>
              <input type="number" name="so_sao" class="form-control" min="0" max="5" value="<?= (int)($editData['so_sao'] ?? 0) ?>">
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
              <label class="form-label fw-semibold">Mô tả</label>
              <textarea name="mo_ta" class="form-control" rows="4"><?= e($editData['mo_ta'] ?? '') ?></textarea>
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
              <label class="form-label fw-semibold">URL hình ảnh chính</label>
              <input type="url" name="hinh_chinh" class="form-control" value="<?= e($editData['hinh_chinh'] ?? '') ?>" placeholder="https://...">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Tiện ích</label>
              <div class="row g-2">
                <?php foreach ($tienIch as $ti): ?>
                <div class="col-6 col-md-4">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="tien_ich[]" value="<?= $ti['id'] ?>"
                      id="ati<?= $ti['id'] ?>" <?= in_array($ti['id'], $editTienIch) ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="ati<?= $ti['id'] ?>"><?= e($ti['icon']) ?> <?= e($ti['ten']) ?></label>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="col-12">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="hien_thi" id="ht" <?= ($editData['hien_thi'] ?? 1) ? 'checked' : '' ?>>
                <label class="form-check-label fw-semibold" for="ht">Hiển thị công khai</label>
              </div>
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

<?php if ($editData): ?>
<script>document.addEventListener('DOMContentLoaded',()=>new bootstrap.Modal(document.getElementById('modalKS')).show())</script>
<?php endif; ?>

<?php require APP . '/views/admin/_layout_close.php'; ?>
