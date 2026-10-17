<?php
declare(strict_types=1);

class AdminController
{
    public function index(): void {
        require_admin();
        $ksModel  = new KhachSanModel();
        $dgModel  = new DanhGiaModel();
        $ndModel  = new NguoiDungModel();
        $stats = [
            'khach_san'    => count($ksModel->tatCaChoAdmin()),
            'danh_gia_cho' => count(array_filter($dgModel->tatCaChoAdmin(), fn($r) => $r['trang_thai'] === 'cho_duyet')),
            'nguoi_dung'   => count($ndModel->tatCa()),
        ];
        $khachSan = array_slice($ksModel->tatCaChoAdmin(), 0, 10);
        $danhGia  = array_filter($dgModel->tatCaChoAdmin(), fn($r) => $r['trang_thai'] === 'cho_duyet');
        require APP . '/views/admin/dashboard.php';
    }

    public function hotels(): void {
        require_admin();
        $ksModel  = new KhachSanModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $act = $_POST['act'] ?? '';

            if ($act === 'toggle') {
                $id = (int)($_POST['id'] ?? 0);
                $ht = (int)($_POST['hien_thi'] ?? 0);
                if ($id > 0) $ksModel->doiTrangThai($id, $ht ? 0 : 1);
                redirect('/index.php?page=admin_hotel');
            }

            if (in_array($act, ['them', 'capnhat'], true)) {
                $id     = (int)($_POST['id'] ?? 0);
                $ten    = trim($_POST['ten'] ?? '');
                $slug   = make_slug($ten) ?: make_slug((string)time());
                $kvId   = (int)($_POST['khu_vuc_id'] ?? 0);
                $lhId   = (int)($_POST['loai_hinh_id'] ?? 0);
                $gia    = max(0, (int)($_POST['gia_tu'] ?? 0));
                $sao    = max(0, min(5, (int)($_POST['so_sao'] ?? 0)));
                $lat    = valid_coord((float)($_POST['lat'] ?? 'x'), -90, 90);
                $lon    = valid_coord((float)($_POST['lon'] ?? 'x'), -180, 180);
                $hinh   = filter_var(trim($_POST['hinh_chinh'] ?? ''), FILTER_VALIDATE_URL) ?: null;

                if (!$ten || !$kvId || !$lhId) {
                    flash('error', 'Vui lòng điền đầy đủ thông tin bắt buộc.');
                } else {
                    $data = [
                        'khu_vuc_id'   => $kvId,
                        'loai_hinh_id' => $lhId,
                        'ten'          => $ten,
                        'slug'         => $slug,
                        'dia_chi'      => trim($_POST['dia_chi'] ?? ''),
                        'mo_ta'        => trim($_POST['mo_ta'] ?? ''),
                        'gia_tu'       => $gia,
                        'so_sao'       => $sao,
                        'lat'          => $lat,
                        'lon'          => $lon,
                        'hinh_chinh'   => $hinh,
                        'email'        => trim($_POST['email'] ?? '') ?: null,
                        'dien_thoai'   => trim($_POST['dien_thoai'] ?? '') ?: null,
                        'website'      => trim($_POST['website'] ?? '') ?: null,
                        'hien_thi'     => isset($_POST['hien_thi']) ? 1 : 0,
                    ];
                    if ($act === 'them') {
                        $newId = $ksModel->them($data);
                        $ids   = array_filter(array_map('intval', (array)($_POST['tien_ich'] ?? [])));
                        $ksModel->capNhatTienIch($newId, $ids);
                        flash('success', 'Đã thêm khách sạn.');
                    } else {
                        if ($id > 0) {
                            $ksModel->capNhat($id, $data);
                            $ids = array_filter(array_map('intval', (array)($_POST['tien_ich'] ?? [])));
                            $ksModel->capNhatTienIch($id, $ids);
                            flash('success', 'Đã cập nhật.');
                        }
                    }
                }
                redirect('/index.php?page=admin_hotel');
            }
        }

        $khachSan = $ksModel->tatCaChoAdmin();
        $khuVuc   = $ksModel->danhSachKhuVuc();
        $loaiHinh = $ksModel->danhSachLoaiHinh();
        $tienIch  = $ksModel->danhSachTienIch();
        $editId   = (int)($_GET['edit'] ?? 0);
        $editData = $editId ? $ksModel->timTheoId($editId) : null;
        $editTienIch = $editId ? array_column($ksModel->tienIch($editId), 'id') : [];
        require APP . '/views/admin/hotels.php';
    }

    public function users(): void {
        require_admin();
        $ndModel = new NguoiDungModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $id = (int)($_POST['id'] ?? 0);
            $ht = (int)($_POST['hoat_dong'] ?? 0);
            if ($id > 0 && $id !== (int)auth()['id']) {
                $ndModel->doiTrangThai($id, $ht ? 0 : 1);
            }
            redirect('/index.php?page=admin_users');
        }

        $nguoiDung = $ndModel->tatCa();
        require APP . '/views/admin/users.php';
    }

    public function reviews(): void {
        require_admin();
        $dgModel = new DanhGiaModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $id  = (int)($_POST['id'] ?? 0);
            $act = $_POST['act'] ?? '';
            if ($id > 0) {
                if ($act === 'duyet')   $dgModel->doiTrangThai($id, 'da_duyet');
                elseif ($act === 'an')  $dgModel->doiTrangThai($id, 'an');
                elseif ($act === 'xoa') $dgModel->xoa($id);
            }
            redirect('/index.php?page=admin_reviews');
        }

        $danhGia = $dgModel->tatCaChoAdmin();
        require APP . '/views/admin/reviews.php';
    }
}
