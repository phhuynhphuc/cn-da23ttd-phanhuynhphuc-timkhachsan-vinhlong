<?php
declare(strict_types=1);

class DanhGiaModel
{
    private PDO $db;

    public function __construct() { $this->db = pdo(); }

    public function layTheoKhachSan(int $ksId): array {
        $st = $this->db->prepare(
            "SELECT dg.*, nd.ho_ten FROM danh_gia dg
             JOIN nguoi_dung nd ON nd.id = dg.nguoi_dung_id
             WHERE dg.khach_san_id = ? AND dg.trang_thai = 'da_duyet' AND nd.tai_khoan_mau = 0
             ORDER BY dg.id DESC"
        );
        $st->execute([$ksId]);
        return $st->fetchAll();
    }

    public function daDanhGia(int $ksId, int $userId): bool {
        $st = $this->db->prepare(
            "SELECT 1 FROM danh_gia WHERE khach_san_id=? AND nguoi_dung_id=?"
        );
        $st->execute([$ksId, $userId]);
        return (bool)$st->fetchColumn();
    }

    public function them(int $ksId, int $userId, int $diem, string $noiDung): bool {
        try {
            $this->db->prepare(
                "INSERT INTO danh_gia (khach_san_id,nguoi_dung_id,diem,noi_dung)
                 VALUES (?,?,?,?)"
            )->execute([$ksId, $userId, $diem, $noiDung]);
            return true;
        } catch (PDOException $error) {
            if ((int)($error->errorInfo[1] ?? 0) === 1062) return false;
            throw $error;
        }
    }

    public function tatCaChoAdmin(): array {
        return $this->db->query(
            "SELECT dg.*, nd.ho_ten, ks.ten AS ten_ks
             FROM danh_gia dg
             JOIN nguoi_dung nd ON nd.id = dg.nguoi_dung_id
             JOIN khach_san ks  ON ks.id = dg.khach_san_id
             ORDER BY dg.id DESC"
        )->fetchAll();
    }

    public function doiTrangThai(int $id, string $trangThai): void {
        $allowed = ['da_duyet', 'an', 'cho_duyet'];
        if (!in_array($trangThai, $allowed, true)) return;
        $this->db->prepare("UPDATE danh_gia SET trang_thai=? WHERE id=?")
                 ->execute([$trangThai, $id]);
    }

    public function xoa(int $id): void {
        $this->db->prepare("DELETE FROM danh_gia WHERE id=?")->execute([$id]);
    }

    public function layTheoNguoiDung(int $userId): array {
        $st = $this->db->prepare(
            "SELECT dg.*, ks.ten AS ten_ks, ks.id AS khach_san_id
             FROM danh_gia dg
             JOIN khach_san ks ON ks.id = dg.khach_san_id
             WHERE dg.nguoi_dung_id = ?
             ORDER BY dg.id DESC"
        );
        $st->execute([$userId]);
        return $st->fetchAll();
    }
}
