<?php
declare(strict_types=1);

class HomeController
{
    public function index(): void {
        $model  = new KhachSanModel();
        $noiBat = $model->noiBatTrangChu(8);
        $khuVuc = $model->danhSachKhuVuc();
        $loaiHinh = $model->danhSachLoaiHinh();
        $markers  = $model->danhSachCoToaDo();
        require APP . '/views/home/index.php';
    }
}
