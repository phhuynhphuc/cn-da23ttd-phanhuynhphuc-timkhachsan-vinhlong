<?php
declare(strict_types=1);

class SearchController
{
    public function index(): void {
        $model = new KhachSanModel();

        $filter = [
            'q'        => trim(substr($_GET['q'] ?? '', 0, 200)),
            'khu_vuc'  => isset($_GET['khu_vuc']) && ctype_digit($_GET['khu_vuc']) ? $_GET['khu_vuc'] : '',
            'loai_hinh'=> isset($_GET['loai_hinh']) && ctype_digit($_GET['loai_hinh']) ? $_GET['loai_hinh'] : '',
            'gia_min'  => isset($_GET['gia_min']) && ctype_digit($_GET['gia_min']) ? $_GET['gia_min'] : '',
            'gia_max'  => isset($_GET['gia_max']) && ctype_digit($_GET['gia_max']) ? $_GET['gia_max'] : '',
            'tien_ich' => array_filter(array_map('intval', (array)($_GET['tien_ich'] ?? []))),
            'sort'     => in_array($_GET['sort'] ?? '', ['gia_asc','gia_desc','diem','moi'], true) ? $_GET['sort'] : 'moi',
        ];

        $trang    = max(1, (int)($_GET['trang'] ?? 1));
        $moiTrang = 9;
        $tongSo   = $model->demTong($filter);
        $tongTrang = (int)ceil($tongSo / $moiTrang);
        $khachSan  = $model->danhSach($filter, $trang, $moiTrang);
        $khuVuc    = $model->danhSachKhuVuc();
        $loaiHinh  = $model->danhSachLoaiHinh();
        $tienIch   = $model->danhSachTienIch();
        $markers   = $model->danhSachCoToaDo();

        require APP . '/views/hotel/search.php';
    }
}
