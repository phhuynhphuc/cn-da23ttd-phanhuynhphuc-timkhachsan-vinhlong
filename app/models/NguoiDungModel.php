<?php
declare(strict_types=1);

class NguoiDungModel
{
    private PDO $db;

    public function __construct() { $this->db = pdo(); }

    public function timTheoEmail(string $email): ?array {
        $st = $this->db->prepare("SELECT * FROM nguoi_dung WHERE email=?");
        $st->execute([mb_strtolower(trim($email))]);
        return $st->fetch() ?: null;
    }

    public function timTheoId(int $id): ?array {
        $st = $this->db->prepare("SELECT id,ho_ten,email,vai_tro,hoat_dong FROM nguoi_dung WHERE id=?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function dangKy(string $hoTen, string $email, string $matKhau): int {
        $st = $this->db->prepare(
            "INSERT INTO nguoi_dung (ho_ten,email,mat_khau) VALUES (?,?,?)"
        );
        $st->execute([
            trim($hoTen),
            mb_strtolower(trim($email)),
            password_hash($matKhau, PASSWORD_DEFAULT)
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function tatCa(): array {
        return $this->db->query("SELECT id,ho_ten,email,vai_tro,hoat_dong,created_at FROM nguoi_dung ORDER BY id DESC")->fetchAll();
    }

    public function doiTrangThai(int $id, int $hoatDong): void {
        $this->db->prepare("UPDATE nguoi_dung SET hoat_dong=? WHERE id=?")->execute([$hoatDong, $id]);
    }
}
