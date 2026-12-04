<?php
declare(strict_types=1);

class ReviewController
{
    public function store(): void {
        require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/index.php');
        csrf_check();

        $ksId    = (int)($_POST['ks_id'] ?? 0);
        $diem    = filter_var($_POST['diem'] ?? null, FILTER_VALIDATE_INT);
        $noiDung = is_string($_POST['noi_dung'] ?? null) ? trim($_POST['noi_dung']) : '';

        $ksModel  = new KhachSanModel();
        $ks       = $ksModel->timTheoId($ksId);
        if (!$ks || !$ks['hien_thi'] || ($ks['thong_tin_trang_thai'] ?? '') !== 'da_xac_minh') redirect('/index.php?page=search');

        $dgModel = new DanhGiaModel();

        $doDaiNoiDung = mb_strlen($noiDung, 'UTF-8');
        if ($diem === false || $diem < 1 || $diem > 5 || $doDaiNoiDung < 10 || $doDaiNoiDung > 1000) {
            flash('error', 'Nội dung đánh giá không hợp lệ (10–1000 ký tự, điểm 1–5).');
        } elseif (!$dgModel->them($ksId, (int)auth()['id'], $diem, $noiDung)) {
            flash('error', 'Bạn đã đánh giá khách sạn này rồi.');
        } else {
            flash('success', 'Cảm ơn! Đánh giá của bạn đang chờ kiểm duyệt.');
        }

        redirect('/index.php?page=hotel&id=' . $ksId . '#danh-gia');
    }
}
