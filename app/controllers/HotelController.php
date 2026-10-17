<?php
declare(strict_types=1);

class HotelController
{
    public function detail(): void {
        $slug  = trim($_GET['slug'] ?? '');
        $model = new KhachSanModel();

        if ($slug) {
            $ks = $model->timTheoSlug($slug);
        } else {
            $id = (int)($_GET['id'] ?? 0);
            $ks = $id > 0 ? $model->timTheoId($id) : null;
        }

        if (!$ks) {
            http_response_code(404);
            require APP . '/views/errors/404.php';
            exit;
        }

        $model->tangLuotXem((int)$ks['id']);

        $tienIch  = $model->tienIch((int)$ks['id']);
        $hinhAnh  = $model->hinhAnh((int)$ks['id']);
        $danhGia  = (new DanhGiaModel())->layTheoKhachSan((int)$ks['id']);
        $goiY     = $model->goiY($ks, 4);

        require APP . '/views/hotel/detail.php';
    }
}
