<?php
declare(strict_types=1);

class SearchController
{
    public function index(): void {
        $model = new KhachSanModel();

        $tienIchIds = [];
        foreach ((array)($_GET['tien_ich'] ?? []) as $id) {
            if (!is_int($id) && !is_string($id)) {
                continue;
            }
            $id = (string)$id;
            if ($id === '' || !ctype_digit($id)) {
                continue;
            }
            $id = (int)$id;
            if ($id > 0) {
                $tienIchIds[$id] = $id;
            }
        }

        $filter = [
            'q'        => trim(mb_substr(is_string($_GET['q'] ?? null) ? $_GET['q'] : '', 0, 200, 'UTF-8')),
            'tinh'     => isset($_GET['tinh']) && is_string($_GET['tinh']) && ctype_digit($_GET['tinh']) ? $_GET['tinh'] : '',
            'khu_vuc'  => isset($_GET['khu_vuc']) && is_string($_GET['khu_vuc']) && ctype_digit($_GET['khu_vuc']) ? $_GET['khu_vuc'] : '',
            'loai_hinh'=> isset($_GET['loai_hinh']) && is_string($_GET['loai_hinh']) && ctype_digit($_GET['loai_hinh']) ? $_GET['loai_hinh'] : '',
            'gia_min'  => isset($_GET['gia_min']) && is_string($_GET['gia_min']) && ctype_digit($_GET['gia_min']) ? $_GET['gia_min'] : '',
            'gia_max'  => isset($_GET['gia_max']) && is_string($_GET['gia_max']) && ctype_digit($_GET['gia_max']) ? $_GET['gia_max'] : '',
            'tien_ich' => array_values($tienIchIds),

        ];

        $khuVuc = $model->danhSachKhuVuc();
        $destination = null;
        if (isset($_GET['diem_den']) && $_GET['diem_den'] !== '') {
            $destination = is_string($_GET['diem_den']) ? DestinationCatalog::findSearchPlace($_GET['diem_den']) : null;
            if (!$destination) {
                http_response_code(404);
                require APP . '/views/errors/404.php';
                return;
            }
            $filter += DestinationCatalog::searchFilters($destination, $khuVuc);
        }
        $sorts = ['moi', 'google', 'diem'];
        $defaultSort = 'moi';
        if (isset($filter['near_lat'])) {
            $sorts[] = 'distance';
            $defaultSort = 'distance';
        }
        $filter['sort'] = in_array($_GET['sort'] ?? null, $sorts, true) ? $_GET['sort'] : $defaultSort;
        if ($filter['tinh'] !== '' && $filter['khu_vuc'] !== '') {
            foreach ($khuVuc as $kv) {
                if ((string)$kv['id'] === $filter['khu_vuc'] && (string)($kv['tinh_id'] ?? '') !== $filter['tinh']) {
                    $filter['khu_vuc'] = '';
                    break;
                }
            }
        }

        $moiTrang = 9;
        $hasVerifiedPrices = $model->demTong(['gia_min' => 1]) > 0;
        $tongSo   = $model->demTong($filter);
        $tongTrang = (int)ceil($tongSo / $moiTrang);
        $trang = max(1, (int)($_GET['trang'] ?? 1));
        $trang = $tongTrang > 0 ? min($trang, $tongTrang) : 1;
        $khachSan  = $model->danhSach($filter, $trang, $moiTrang);
        $tinhs     = $model->danhSachTinh();
        $loaiHinh  = $model->danhSachLoaiHinh();
        $tienIch   = $model->danhSachTienIch();
        if ($trang === 1 && array_filter(array_diff_key($filter, ['sort'=>true]), fn($v) => $v !== '' && $v !== [])) {
            $history = $_SESSION['hotel_searches'] ?? [];
            if (!$history || end($history) !== $filter) $history[] = $filter;
            $_SESSION['hotel_searches'] = array_slice($history, -10);
        }
        require APP . '/views/hotel/search.php';
    }
}
