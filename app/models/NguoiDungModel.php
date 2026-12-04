<?php
declare(strict_types=1);

class NguoiDungModel
{
    private PDO $db;

    public function __construct() { $this->db = pdo(); }

    public static function laQuanTriGoc(array $user): bool {
        return mb_strtolower(trim((string)($user['email'] ?? ''))) === 'admin@vinhlong.local';
    }

    public function timTheoEmail(string $email): ?array {
        $st = $this->db->prepare("SELECT * FROM nguoi_dung WHERE email=? AND da_xoa_luc IS NULL");
        $st->execute([mb_strtolower(trim($email))]);
        return $st->fetch() ?: null;
    }

    public function timDangNhap(string $identifier): ?array {
        $identifier = trim($identifier);
        if (mb_strtolower(trim($identifier)) === 'admin') {
            $st = $this->db->prepare("SELECT * FROM nguoi_dung WHERE email=? AND vai_tro='admin' AND da_xoa_luc IS NULL LIMIT 1");
            $st->execute(['admin@vinhlong.local']);
            return $st->fetch() ?: null;
        }
        // Email is the unique identifier; display names are accepted only when unambiguous.
        if (str_contains($identifier, '@')) {
            return $this->timTheoEmail($identifier);
        }
        if ($identifier === '') return null;
        $st = $this->db->prepare("SELECT * FROM nguoi_dung WHERE ho_ten=? AND da_xoa_luc IS NULL LIMIT 2");
        $st->execute([$identifier]);
        $users = $st->fetchAll();
        return count($users) === 1 ? $users[0] : null;
    }

    public function timTheoId(int $id): ?array {
        $st = $this->db->prepare("SELECT id,ho_ten,email,vai_tro,hoat_dong,so_dien_thoai,phien_ban_xac_thuc,tai_khoan_mau FROM nguoi_dung WHERE id=? AND da_xoa_luc IS NULL");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function timTheoDienThoai(string $phone): ?array {
        $st = $this->db->prepare("SELECT * FROM nguoi_dung WHERE so_dien_thoai=? AND da_xoa_luc IS NULL");
        $st->execute([$phone]);
        return $st->fetch() ?: null;
    }

    public function datLaiMatKhau(int $id, int $version, string $channel, string $contact, string $password): bool {
        $field = $channel === 'email' ? 'email' : 'so_dien_thoai';
        $st = $this->db->prepare(
            "UPDATE nguoi_dung SET mat_khau=?, phien_ban_xac_thuc=phien_ban_xac_thuc+1
             WHERE id=? AND phien_ban_xac_thuc=? AND hoat_dong=1 AND da_xoa_luc IS NULL AND {$field}=?"
        );
        $st->execute([password_hash($password, PASSWORD_DEFAULT), $id, $version, $contact]);
        return $st->rowCount() === 1;
    }

    public function luuDienThoai(int $id, int $version, string $phone): bool {
        $st = $this->db->prepare(
            "UPDATE nguoi_dung SET so_dien_thoai=?
             WHERE id=? AND phien_ban_xac_thuc=? AND hoat_dong=1 AND da_xoa_luc IS NULL AND so_dien_thoai IS NULL"
        );
        try {
            $st->execute([$phone, $id, $version]);
        } catch (PDOException $error) {
            if ((int)($error->errorInfo[1] ?? 0) === 1062) return false;
            throw $error;
        }
        return $st->rowCount() === 1;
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
        return $this->db->query("SELECT id,ho_ten,email,vai_tro,hoat_dong,created_at FROM nguoi_dung WHERE da_xoa_luc IS NULL ORDER BY id DESC")->fetchAll();
    }

    public function taoQuanTri(string $hoTen, string $email, string $matKhau): int {
        $st = $this->db->prepare("INSERT INTO nguoi_dung (ho_ten,email,mat_khau,vai_tro) VALUES (?,?,?,'admin')");
        $st->execute([trim($hoTen), mb_strtolower(trim($email)), password_hash($matKhau, PASSWORD_DEFAULT)]);
        return (int)$this->db->lastInsertId();
    }

    public function doiTrangThai(int $id, int $hoatDong): void {
        $this->db->prepare("UPDATE nguoi_dung SET hoat_dong=? WHERE id=? AND email <> 'admin@vinhlong.local'")->execute([$hoatDong, $id]);
    }

    // Lock administrators and both accounts in one order to serialize removals.
    public function quanLyTaiKhoan(int $actorId, int $id, string $action): void {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare("SELECT id,email,vai_tro,hoat_dong,da_xoa_luc FROM nguoi_dung
                WHERE vai_tro='admin' OR id IN (?,?) ORDER BY id FOR UPDATE");
            $st->execute([$actorId, $id]);
            $rows = [];
            $activeAdmins = 0;
            foreach ($st->fetchAll() as $row) {
                $rows[(int)$row['id']] = $row;
                if ($row['vai_tro'] === 'admin' && $row['hoat_dong'] && $row['da_xoa_luc'] === null) $activeAdmins++;
            }
            $actor = $rows[$actorId] ?? null;
            $target = $rows[$id] ?? null;
            if (!$actor || $actor['vai_tro'] !== 'admin' || !$actor['hoat_dong'] || $actor['da_xoa_luc'] !== null) {
                throw new DomainException('Bạn không có quyền quản lý người dùng.');
            }
            if ($actorId === $id) throw new DomainException('Bạn không thể tự xóa hoặc khóa tài khoản của mình.');
            if (!$target || $target['da_xoa_luc'] !== null) throw new DomainException('Người dùng không tồn tại hoặc đã được xóa.');
            if (self::laQuanTriGoc($target)) throw new DomainException('Không thể khóa hoặc xóa tài khoản quản trị viên gốc.');
            if (!in_array($action, ['delete', 'toggle'], true)) throw new DomainException('Thao tác không hợp lệ.');
            if ($target['vai_tro'] === 'admin' && $target['hoat_dong'] && $activeAdmins <= 1) {
                throw new DomainException('Không thể xóa hoặc khóa quản trị viên hoạt động cuối cùng.');
            }
            if ($action === 'delete') {
                // Retain the row and all foreign keys; remove account credentials and contacts.
                $st = $this->db->prepare("UPDATE nguoi_dung SET da_xoa_luc=CURRENT_TIMESTAMP,
                    hoat_dong=0, phien_ban_xac_thuc=phien_ban_xac_thuc+1, ho_ten=?, email=?,
                    so_dien_thoai=NULL, mat_khau=?, vai_tro='user' WHERE id=?");
                $st->execute(['Người dùng đã xóa', 'deleted-' . $id . '-' . bin2hex(random_bytes(12)) . '@example.invalid',
                    password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT), $id]);
            } else {
                $st = $this->db->prepare('UPDATE nguoi_dung SET hoat_dong=?, phien_ban_xac_thuc=phien_ban_xac_thuc+1 WHERE id=?');
                $st->execute([$target['hoat_dong'] ? 0 : 1, $id]);
            }
            $this->db->commit();
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $error;
        }
    }
}
