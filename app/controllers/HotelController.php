<?php
declare(strict_types=1);

class HotelController
{
    public function detail(): void {
        $slugInput = $_GET['slug'] ?? '';
        if (!is_string($slugInput)) {
            http_response_code(400);
            exit('Tham số cơ sở lưu trú không hợp lệ.');
        }
        $slug  = trim($slugInput);
        $model = new KhachSanModel();

        if ($slug) {
            $ks = $model->timTheoSlug($slug, (auth()['vai_tro'] ?? null) === 'admin');
        } else {
            $id = (int)($_GET['id'] ?? 0);
            $ks = $id > 0 ? $model->timTheoId($id) : null;
            if ($ks && empty($ks['hien_thi']) && (auth()['vai_tro'] ?? null) !== 'admin') $ks = null;
        }

        if (!$ks || ((empty($ks['hien_thi']) || ($ks['thong_tin_trang_thai'] ?? '') !== 'da_xac_minh') && (auth()['vai_tro'] ?? null) !== 'admin')) {
            http_response_code(404);
            require APP . '/views/errors/404.php';
            exit;
        }

        $model->tangLuotXem((int)$ks['id']);
        if ($user = auth()) {
            $model->ghiLichSuXem((int)$user['id'], (int)$ks['id']);
        }

        $tienIch  = $model->tienIch((int)$ks['id']);
        $hinhAnh  = $model->hinhAnh((int)$ks['id']);
        $danhGia  = (new DanhGiaModel())->layTheoKhachSan((int)$ks['id']);
        $ganDay = $model->ganDay($ks);
        $goiY     = $model->goiY($ks, 4);

        require APP . '/views/hotel/detail.php';
    }
}
