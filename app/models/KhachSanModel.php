<?php
declare(strict_types=1);

class KhachSanModel
{
    private PDO $db;

    public function __construct() {
        $this->db = pdo();
    }

    public function danhSach(array $filter = [], int $trang = 1, int $moiTrang = 12): array {
        [$where, $params] = $this->buildWhere($filter);

        $orderMap = ['gia_asc' => 'ks.gia_tu ASC', 'gia_desc' => 'ks.gia_tu DESC', 'diem' => 'diem_tb DESC', 'moi' => 'ks.id DESC'];
        $order = $orderMap[$filter['sort'] ?? ''] ?? 'ks.id DESC';

        $offset = ($trang - 1) * $moiTrang;

        $sql = "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh,
                       COALESCE(AVG(dg.diem),0) AS diem_tb,
                       COUNT(DISTINCT dg.id) AS so_danh_gia
                FROM khach_san ks
                JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
                JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
                LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
                WHERE {$where}
                GROUP BY ks.id
                ORDER BY {$order}
                LIMIT :limit OFFSET :offset";

        $st = $this->db->prepare($sql);
        foreach ($params as $k => $v) $st->bindValue($k, $v);
        $st->bindValue(':limit',  $moiTrang, PDO::PARAM_INT);
        $st->bindValue(':offset', $offset,   PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function demTong(array $filter = []): int {
        [$where, $params] = $this->buildWhere($filter);
        $sql = "SELECT COUNT(DISTINCT ks.id)
                FROM khach_san ks
                JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
                JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
                LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
                LEFT JOIN khach_san_tien_ich kti ON kti.khach_san_id = ks.id
                WHERE {$where}";
        $st = $this->db->prepare($sql);
        foreach ($params as $k => $v) $st->bindValue($k, $v);
        $st->execute();
        return (int)$st->fetchColumn();
    }

    private function buildWhere(array $f): array {
        $conds  = ['ks.hien_thi = 1'];
        $params = [];

        if (!empty($f['q'])) {
            $conds[] = '(ks.ten LIKE :q OR ks.dia_chi LIKE :q OR kv.ten LIKE :q)';
            $params[':q'] = '%' . addcslashes($f['q'], '%_') . '%';
        }
        if (!empty($f['khu_vuc'])) {
            $conds[] = 'ks.khu_vuc_id = :kv';
            $params[':kv'] = (int)$f['khu_vuc'];
        }
        if (!empty($f['loai_hinh'])) {
            $conds[] = 'ks.loai_hinh_id = :lh';
            $params[':lh'] = (int)$f['loai_hinh'];
        }
        if (isset($f['gia_min']) && $f['gia_min'] !== '') {
            $conds[] = 'ks.gia_tu >= :gmin';
            $params[':gmin'] = max(0, (int)$f['gia_min']);
        }
        if (isset($f['gia_max']) && $f['gia_max'] !== '') {
            $conds[] = 'ks.gia_tu <= :gmax';
            $params[':gmax'] = max(0, (int)$f['gia_max']);
        }
        if (!empty($f['tien_ich'])) {
            $ids = array_map('intval', (array)$f['tien_ich']);
            $ids = array_filter($ids, fn($v) => $v > 0);
            if ($ids) {
                $ph = implode(',', array_fill(0, count($ids), '?'));
                $conds[] = "ks.id IN (SELECT khach_san_id FROM khach_san_tien_ich WHERE tien_ich_id IN ({$ph}) GROUP BY khach_san_id HAVING COUNT(*)=" . count($ids) . ")";
                foreach ($ids as $id) $params[] = $id;
            }
        }

        return [implode(' AND ', $conds), $params];
    }

    public function timTheoSlug(string $slug): ?array {
        $st = $this->db->prepare(
            "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh,
                    COALESCE(AVG(dg.diem),0) AS diem_tb,
                    COUNT(DISTINCT dg.id) AS so_danh_gia
             FROM khach_san ks
             JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
             JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
             LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
             WHERE ks.slug = ? AND ks.hien_thi = 1
             GROUP BY ks.id"
        );
        $st->execute([$slug]);
        return $st->fetch() ?: null;
    }

    public function timTheoId(int $id): ?array {
        $st = $this->db->prepare(
            "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh,
                    COALESCE(AVG(dg.diem),0) AS diem_tb,
                    COUNT(DISTINCT dg.id) AS so_danh_gia
             FROM khach_san ks
             JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
             JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
             LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
             WHERE ks.id = ?
             GROUP BY ks.id"
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function tienIch(int $ksId): array {
        $st = $this->db->prepare(
            "SELECT ti.ten, ti.icon FROM tien_ich ti
             JOIN khach_san_tien_ich kti ON kti.tien_ich_id = ti.id
             WHERE kti.khach_san_id = ?"
        );
        $st->execute([$ksId]);
        return $st->fetchAll();
    }

    public function hinhAnh(int $ksId): array {
        $st = $this->db->prepare(
            "SELECT * FROM hinh_anh WHERE khach_san_id = ? ORDER BY thu_tu ASC"
        );
        $st->execute([$ksId]);
        return $st->fetchAll();
    }

    public function goiY(array $ks, int $limit = 4): array {
        $skip = (int)$ks['id'];
        $st = $this->db->prepare(
            "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh,
                    COALESCE(AVG(dg.diem),0) AS diem_tb,
                    COUNT(DISTINCT dg.id) AS so_danh_gia,
                    (
                      (ks.khu_vuc_id  = :kv)  * 3 +
                      (ks.loai_hinh_id = :lh) * 2 +
                      (ABS(CAST(ks.gia_tu AS SIGNED) - CAST(:gia AS SIGNED)) < 200000) * 1
                    ) AS score
             FROM khach_san ks
             JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
             JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
             LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
             WHERE ks.hien_thi = 1 AND ks.id != :skip
             GROUP BY ks.id
             ORDER BY score DESC, diem_tb DESC
             LIMIT :lim"
        );
        $st->bindValue(':kv',   (int)$ks['khu_vuc_id'],   PDO::PARAM_INT);
        $st->bindValue(':lh',   (int)$ks['loai_hinh_id'],  PDO::PARAM_INT);
        $st->bindValue(':gia',  (int)$ks['gia_tu'],        PDO::PARAM_INT);
        $st->bindValue(':skip', $skip,                     PDO::PARAM_INT);
        $st->bindValue(':lim',  $limit,                    PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function tangLuotXem(int $id): void {
        $this->db->prepare("UPDATE khach_san SET luot_xem = luot_xem + 1 WHERE id = ?")
                 ->execute([$id]);
    }

    public function tatCaChoAdmin(): array {
        return $this->db->query(
            "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh
             FROM khach_san ks
             JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
             JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
             ORDER BY ks.id DESC"
        )->fetchAll();
    }

    public function them(array $data): int {
        $st = $this->db->prepare(
            "INSERT INTO khach_san (khu_vuc_id,loai_hinh_id,ten,slug,dia_chi,mo_ta,gia_tu,so_sao,lat,lon,hinh_chinh,email,dien_thoai,website,hien_thi)
             VALUES (:kv,:lh,:ten,:slug,:dc,:mt,:gia,:sao,:lat,:lon,:hinh,:email,:dt,:web,:ht)"
        );
        $st->execute($data);
        return (int)$this->db->lastInsertId();
    }

    public function capNhat(int $id, array $data): void {
        $sets = implode(',', array_map(fn($k) => "{$k}=:{$k}", array_keys($data)));
        $data['id'] = $id;
        $this->db->prepare("UPDATE khach_san SET {$sets} WHERE id=:id")->execute($data);
    }

    public function doiTrangThai(int $id, int $hienThi): void {
        $this->db->prepare("UPDATE khach_san SET hien_thi=? WHERE id=?")->execute([$hienThi, $id]);
    }

    public function capNhatTienIch(int $ksId, array $ids): void {
        $this->db->prepare("DELETE FROM khach_san_tien_ich WHERE khach_san_id=?")->execute([$ksId]);
        if (!$ids) return;
        $vals = implode(',', array_fill(0, count($ids), "(?,?)"));
        $params = [];
        foreach ($ids as $id) { $params[] = $ksId; $params[] = (int)$id; }
        $this->db->prepare("INSERT IGNORE INTO khach_san_tien_ich(khach_san_id,tien_ich_id) VALUES {$vals}")->execute($params);
    }

    public function danhSachKhuVuc(): array {
        return $this->db->query("SELECT * FROM khu_vuc WHERE trang_thai=1 ORDER BY thu_tu ASC")->fetchAll();
    }

    public function danhSachLoaiHinh(): array {
        return $this->db->query("SELECT * FROM loai_hinh WHERE trang_thai=1")->fetchAll();
    }

    public function danhSachTienIch(): array {
        return $this->db->query("SELECT * FROM tien_ich ORDER BY ten ASC")->fetchAll();
    }

    public function noiBatTrangChu(int $limit = 8): array {
        $st = $this->db->prepare(
            "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh,
                    COALESCE(AVG(dg.diem),0) AS diem_tb,
                    COUNT(DISTINCT dg.id) AS so_danh_gia
             FROM khach_san ks
             JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
             JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
             LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
             WHERE ks.hien_thi = 1
             GROUP BY ks.id
             ORDER BY diem_tb DESC, ks.luot_xem DESC
             LIMIT ?"
        );
        $st->execute([$limit]);
        return $st->fetchAll();
    }

    public function danhSachCoToaDo(): array {
        $st = $this->db->query(
            "SELECT ks.id, ks.ten, ks.slug, ks.lat, ks.lon, ks.gia_tu,
                    kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh
             FROM khach_san ks
             JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
             JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
             WHERE ks.hien_thi=1 AND ks.lat IS NOT NULL AND ks.lon IS NOT NULL"
        );
        return $st->fetchAll();
    }
}
