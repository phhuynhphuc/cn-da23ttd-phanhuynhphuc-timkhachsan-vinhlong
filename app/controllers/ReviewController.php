<?php
declare(strict_types=1);

class ReviewController
{
    public function store(): void {
        require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/index.php');
        csrf_check();

        $ksId    = (int)($_POST['ks_id'] ?? 0);
        $diem    = (int)($_POST['diem'] ?? 0);
        $noiDung = trim($_POST['noi_dung'] ?? '');

        $ksModel  = new KhachSanModel();
        $ks       = $ksModel->timTheoId($ksId);
        if (!$ks) redirect('/index.php');

        $dgModel = new DanhGiaModel();

        if ($diem < 1 || $diem > 5 || strlen($noiDung) < 10 || strlen($noiDung) > 1000) {
            flash('error', 'Nội dung đánh giá không hợp lệ (10–1000 ký tự, điểm 1–5).');
        } elseif ($dgModel->daDanhGia($ksId, (int)auth()['id'])) {
            flash('error', 'Bạn đã đánh giá khách sạn này rồi.');
        } else {
            $dgModel->them($ksId, (int)auth()['id'], $diem, $noiDung);
            flash('success', 'Cảm ơn! Đánh giá của bạn đang chờ kiểm duyệt.');
        }

        redirect('/index.php?page=hotel&id=' . $ksId . '#danh-gia');
    }
}
