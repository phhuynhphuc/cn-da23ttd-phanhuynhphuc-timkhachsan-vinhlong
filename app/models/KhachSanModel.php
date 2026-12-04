<?php
declare(strict_types=1);

class KhachSanModel
{
    public const MIN_GOOGLE_RATING = 3.0;

    private function recommendationRatingCondition(): string {
        return "ks.google_rating BETWEEN " . self::MIN_GOOGLE_RATING . " AND 5
            AND ks.google_review_count > 0
            AND ks.google_checked_at IS NOT NULL AND ks.google_checked_at <= NOW()
            AND LOWER(ks.google_source_url) REGEXP '^https?://((www[.])?google[.]com([.]vn)?|maps[.]google[.]com)([/?#]|$)'";
    }

    private PDO $db;

    public function __construct() {
        $this->db = pdo();
    }

    public function danhSach(array $filter = [], int $trang = 1, int $moiTrang = 12): array {
        [$where, $params] = $this->buildWhere($filter);

        $orderMap = ['diem' => 'diem_tb DESC, so_danh_gia DESC, ks.id DESC', 'moi' => 'ks.id DESC'];
        $orderMap['google'] = 'ks.google_rating IS NULL ASC, ks.google_rating DESC, ks.google_review_count DESC, ks.id DESC';
        $order = $orderMap[$filter['sort'] ?? ''] ?? 'ks.id DESC';
        $distance = $this->distanceExpression($filter);
        $distanceSelect = $distance === null ? '' : ", {$distance} AS distance_km";
        if ($distance !== null && ($filter['sort'] ?? 'distance') === 'distance') $order = 'distance_km ASC, ks.google_rating DESC, ks.id ASC';

        $offset = ($trang - 1) * $moiTrang;

        $sql = "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh,
                       COALESCE(AVG(IF(nd.tai_khoan_mau = 0, dg.diem, NULL)),0) AS diem_tb,
                       COUNT(DISTINCT IF(nd.tai_khoan_mau = 0, dg.id, NULL)) AS so_danh_gia{$distanceSelect}
                FROM khach_san ks
                JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
                JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
                LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
                LEFT JOIN nguoi_dung nd ON nd.id = dg.nguoi_dung_id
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
                WHERE {$where}";
        $st = $this->db->prepare($sql);
        foreach ($params as $k => $v) $st->bindValue($k, $v);
        $st->execute();
        return (int)$st->fetchColumn();
    }

    private function distanceExpression(array $filter): ?string {
        $lat = $filter['near_lat'] ?? null;
        $lon = $filter['near_lon'] ?? null;
        if (!is_numeric($lat) || !is_numeric($lon) || abs((float)$lat) > 90 || abs((float)$lon) > 180) return null;
        $lat = sprintf('%.7F', (float)$lat);
        $lon = sprintf('%.7F', (float)$lon);
        return "(6371 * 2 * ASIN(SQRT(LEAST(1, GREATEST(0, POW(SIN(RADIANS(ks.lat - {$lat}) / 2), 2) + COS(RADIANS({$lat})) * COS(RADIANS(ks.lat)) * POW(SIN(RADIANS(ks.lon - {$lon}) / 2), 2))))))";
    }

    private function buildWhere(array $f): array {
        $conds  = ["ks.hien_thi = 1", "ks.thong_tin_trang_thai = 'da_xac_minh'", "kv.tinh_id IN (SELECT id FROM tinh WHERE trang_thai=1)"];
        $params = [];
        $conds[] = $this->recommendationRatingCondition();
        if (($distance = $this->distanceExpression($f)) !== null) {
            $conds[] = "ks.toa_do_trang_thai='da_xac_minh' AND COALESCE(ks.toa_do_nguon,'') != '' AND ks.lat BETWEEN -90 AND 90 AND ks.lon BETWEEN -180 AND 180 AND NOT (ks.lat=0 AND ks.lon=0)";
            $radius = max(1, min(100, (float)($f['radius_km'] ?? 30)));
            $conds[] = $distance . ' <= ' . sprintf('%.2F', $radius);
        }

        if (($f['q'] ?? '') !== '') {
            $conds[] = '(ks.ten LIKE :q1 OR ks.dia_chi LIKE :q2 OR kv.ten LIKE :q3)';
            $query = '%' . addcslashes($f['q'], '\\%_') . '%';
            $params[':q1'] = $query;
            $params[':q2'] = $query;
            $params[':q3'] = $query;
        }
        if (!empty($f['tinh'])) {
            $conds[] = 'kv.tinh_id = :tinh';
            $params[':tinh'] = (int)$f['tinh'];
        }
        if (!empty($f['khu_vuc'])) {
            $conds[] = 'ks.khu_vuc_id = :kv';
            $params[':kv'] = (int)$f['khu_vuc'];
        }
        if (isset($f['khu_vuc_ids'])) {
            $areaIds = array_values(array_unique(array_filter(array_map('intval', (array)$f['khu_vuc_ids']), fn($id) => $id > 0)));
            $conds[] = $areaIds ? 'ks.khu_vuc_id IN (' . implode(',', $areaIds) . ')' : '1=0';
        }
        if (!empty($f['loai_hinh'])) {
            $conds[] = 'ks.loai_hinh_id = :lh';
            $params[':lh'] = (int)$f['loai_hinh'];
        }
        if (isset($f['gia_min']) && $f['gia_min'] !== '') {
            $conds[] = "ks.gia_trang_thai = 'da_xac_minh' AND ks.gia_tu > 0 AND ks.gia_tu >= :gmin";
            $params[':gmin'] = max(0, (int)$f['gia_min']);
        }
        if (isset($f['gia_max']) && $f['gia_max'] !== '') {
            $conds[] = "ks.gia_trang_thai = 'da_xac_minh' AND ks.gia_tu > 0 AND ks.gia_tu <= :gmax";
            $params[':gmax'] = max(0, (int)$f['gia_max']);
        }
        if (!empty($f['tien_ich'])) {
            $ids = array_values(array_unique(array_filter(
                array_map('intval', (array)$f['tien_ich']),
                fn($v) => $v > 0
            )));
            if ($ids) {
                $placeholders = [];
                foreach (array_values($ids) as $index => $id) {
                    $placeholder = ':ti_' . $index;
                    $placeholders[] = $placeholder;
                    $params[$placeholder] = $id;
                }
                $ph = implode(',', $placeholders);
                $conds[] = "ks.thong_tin_trang_thai = 'da_xac_minh' AND ks.id IN (SELECT khach_san_id FROM khach_san_tien_ich WHERE trang_thai='da_xac_minh' AND COALESCE(nguon_xac_minh,'')!='' AND tien_ich_id IN ({$ph}) GROUP BY khach_san_id HAVING COUNT(DISTINCT tien_ich_id)=" . count($ids) . ")";
            }
        }

        return [implode(' AND ', $conds), $params];
    }

    public function timTheoSlug(string $slug, bool $includeHidden = false): ?array {
        $st = $this->db->prepare(
            "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh,
                    COALESCE(AVG(IF(nd.tai_khoan_mau = 0, dg.diem, NULL)),0) AS diem_tb,
                    COUNT(DISTINCT IF(nd.tai_khoan_mau = 0, dg.id, NULL)) AS so_danh_gia
             FROM khach_san ks
             JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
             JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
             LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
             LEFT JOIN nguoi_dung nd ON nd.id = dg.nguoi_dung_id
             WHERE ks.slug = ? AND ((ks.hien_thi = 1 AND ks.thong_tin_trang_thai = 'da_xac_minh') OR ? = 1)
             GROUP BY ks.id"
        );
        $st->execute([$slug, $includeHidden ? 1 : 0]);
        return $st->fetch() ?: null;
    }

    public function timTheoId(int $id): ?array {
        $st = $this->db->prepare(
            "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh,
                    COALESCE(AVG(IF(nd.tai_khoan_mau = 0, dg.diem, NULL)),0) AS diem_tb,
                    COUNT(DISTINCT IF(nd.tai_khoan_mau = 0, dg.id, NULL)) AS so_danh_gia
             FROM khach_san ks
             JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
             JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
             LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
             LEFT JOIN nguoi_dung nd ON nd.id = dg.nguoi_dung_id
             WHERE ks.id = ?
             GROUP BY ks.id"
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function tienIch(int $ksId): array {
        $st = $this->db->prepare(
            "SELECT ti.id, ti.ten, ti.icon FROM tien_ich ti
             JOIN khach_san_tien_ich kti ON kti.tien_ich_id = ti.id
             WHERE kti.khach_san_id = ? AND kti.trang_thai = 'da_xac_minh'
               AND COALESCE(kti.nguon_xac_minh, '') != ''"
        );
        $st->execute([$ksId]);
        return $st->fetchAll();
    }

    public function tienIchChoAdmin(int $ksId): array {
        $st = $this->db->prepare("SELECT ti.id, ti.ten, ti.icon, kti.trang_thai, kti.nguon_xac_minh FROM tien_ich ti JOIN khach_san_tien_ich kti ON kti.tien_ich_id=ti.id WHERE kti.khach_san_id=?");
        $st->execute([$ksId]);
        return $st->fetchAll();
    }

    public function hinhAnh(int $ksId): array {
        $st = $this->db->prepare(
            "SELECT * FROM hinh_anh WHERE khach_san_id = ? AND trang_thai = 'da_xac_minh'
             AND COALESCE(quyen_su_dung, '') != '' AND COALESCE(nguon_anh, '') != ''
             ORDER BY thu_tu ASC, id ASC"
        );
        $st->execute([$ksId]);
        return $st->fetchAll();
    }

    public function hinhAnhChoAdmin(int $ksId): array {
        $st = $this->db->prepare("SELECT * FROM hinh_anh WHERE khach_san_id = ? ORDER BY thu_tu ASC, id ASC");
        $st->execute([$ksId]);
        return $st->fetchAll();
    }

    public function capNhatAnhProvenance(int $hotelId, int $photoId, string $status, string $source, string $rights): void {
        $verified = $status === 'da_xac_minh' && safe_web_url($source) !== null && trim($rights) !== '';
        $st = $this->db->prepare("UPDATE hinh_anh SET nguon_anh=?, quyen_su_dung=?, trang_thai=?, xac_minh_luc=? WHERE id=? AND khach_san_id=?");
        $savedStatus = $status === 'tu_choi' ? 'tu_choi' : ($verified ? 'da_xac_minh' : 'chua_xac_minh');
        $st->execute([$source, $rights, $savedStatus, $verified ? date('Y-m-d H:i:s') : null, $photoId, $hotelId]);
    }

    public function themAnh(int $hotelId, string $path, string $alt, string $source, string $rights): int {
        $st = $this->db->prepare("INSERT INTO hinh_anh (khach_san_id, duong_dan, alt_text, thu_tu, nguon_anh, quyen_su_dung, trang_thai) VALUES (?, ?, ?, COALESCE((SELECT MAX_ORDER FROM (SELECT MAX(thu_tu) AS MAX_ORDER FROM hinh_anh WHERE khach_san_id=?) x),0)+1, ?, ?, 'chua_xac_minh')");
        $st->execute([$hotelId, $path, $alt, $hotelId, $source, $rights]);
        return (int)$this->db->lastInsertId();
    }

    public function goiY(array $ks, int $limit = 4): array {
        $ratingCondition = $this->recommendationRatingCondition();
        $skip = (int)$ks['id'];
        $st = $this->db->prepare(
            "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh,
                    COALESCE(AVG(IF(nd.tai_khoan_mau = 0, dg.diem, NULL)),0) AS diem_tb,
                    COUNT(DISTINCT IF(nd.tai_khoan_mau = 0, dg.id, NULL)) AS so_danh_gia,
                    (
                      (ks.khu_vuc_id  = :kv)  * 3 +
                      (ks.loai_hinh_id = :lh) * 2 +
                      (ks.gia_trang_thai = 'da_xac_minh' AND ks.gia_tu > 0 AND :gia_a > 0 AND ABS(CAST(ks.gia_tu AS SIGNED) - :gia_b) < 200000) * 1
                    ) AS score
             FROM khach_san ks
             JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
             JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
             LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
             LEFT JOIN nguoi_dung nd ON nd.id = dg.nguoi_dung_id
             WHERE ks.hien_thi = 1 AND ks.thong_tin_trang_thai = 'da_xac_minh' AND ks.id != :skip
               AND {$ratingCondition}
               AND kv.tinh_id IN (SELECT id FROM tinh WHERE trang_thai=1)
               AND (ks.khu_vuc_id = :kv_match OR ks.loai_hinh_id = :lh_match)
             GROUP BY ks.id
             ORDER BY score DESC, diem_tb DESC, ks.id ASC
             LIMIT :lim"
        );
        $st->bindValue(':kv',   (int)$ks['khu_vuc_id'],   PDO::PARAM_INT);
        $st->bindValue(':lh',   (int)$ks['loai_hinh_id'],  PDO::PARAM_INT);
        $sourcePrice = ($ks['gia_trang_thai'] ?? '') === 'da_xac_minh' ? (int)$ks['gia_tu'] : 0;
        $st->bindValue(':gia_a', $sourcePrice, PDO::PARAM_INT);
        $st->bindValue(':gia_b', $sourcePrice, PDO::PARAM_INT);
        $st->bindValue(':kv_match', (int)$ks['khu_vuc_id'], PDO::PARAM_INT);
        $st->bindValue(':lh_match', (int)$ks['loai_hinh_id'], PDO::PARAM_INT);
        $st->bindValue(':skip', $skip,                     PDO::PARAM_INT);
        $st->bindValue(':lim',  $limit,                    PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function goiYTimKiem(int $limit = 4): array {
        $scores = [];
        $hotels = [];
        // Stable score sorting gives ties to the most recent matching search.
        foreach (array_reverse(array_slice($_SESSION['hotel_searches'] ?? [], -10)) as $filter) {
            foreach ($this->danhSach($filter, 1, 50) as $hotel) {
                $id = (int)$hotel['id'];
                $scores[$id] = ($scores[$id] ?? 0) + 1;
                $hotels[$id] ??= $hotel;
            }
        }
        arsort($scores);
        return array_map(fn($id) => $hotels[$id], array_slice(array_keys($scores), 0, $limit));
    }

    public function ganDay(array $hotel, int $limit = 4): array {
        $valid = static fn($h) => ($h['toa_do_trang_thai'] ?? '') === 'da_xac_minh'
            && !empty($h['toa_do_nguon']) && is_numeric($h['lat'] ?? null) && is_numeric($h['lon'] ?? null)
            && abs((float)$h['lat']) <= 90 && abs((float)$h['lon']) <= 180
            && ((float)$h['lat'] != 0 || (float)$h['lon'] != 0);
        if (!$valid($hotel)) return [];
        if ($limit <= 0) return [];
        $rows = $this->danhSach([
            'near_lat' => $hotel['lat'],
            'near_lon' => $hotel['lon'],
            'radius_km' => 20,
        ], 1, $limit + 1);
        $neighbors = array_filter($rows, static fn($row) => (int)$row['id'] !== (int)$hotel['id']);
        return array_slice(array_values($neighbors), 0, $limit);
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

    public function referencesActive(int $khuVucId, int $loaiHinhId): bool {
        $st = $this->db->prepare(
            "SELECT 1 FROM khu_vuc kv CROSS JOIN loai_hinh lh
             WHERE kv.id = :kv AND kv.trang_thai = 1
               AND lh.id = :lh AND lh.trang_thai = 1"
        );
        $st->execute([':kv' => $khuVucId, ':lh' => $loaiHinhId]);
        return (bool)$st->fetchColumn();
    }

    public function taoSlugDuyNhat(string $ten, ?int $excludeId = null): string
    {
        $base = make_slug($ten) ?: make_slug((string)time());
        $slug = $base;
        $suffix = 1;
        while (true) {
            $sql = 'SELECT id FROM khach_san WHERE slug = ?';
            $params = [$slug];
            if ($excludeId !== null) {
                $sql .= ' AND id != ?';
                $params[] = $excludeId;
            }
            $st = $this->db->prepare($sql);
            $st->execute($params);
            if (!$st->fetchColumn()) break;
            $suffix++;
            $slug = $base . '-' . $suffix;
        }
        return $slug;
    }

    public function them(array $data): int {
        $cols = implode(',', array_keys($data));
        $vals = implode(',', array_map(fn($k) => ":{$k}", array_keys($data)));
        $st = $this->db->prepare("INSERT INTO khach_san ({$cols}) VALUES ({$vals})");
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

    public function capNhatTienIch(int $ksId, array $ids, array $verifiedIds = [], ?string $source = null): void {
        $ownsTransaction = !$this->db->inTransaction();
        if ($ownsTransaction) {
            $this->db->beginTransaction();
        }
        try {
            $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn($id) => $id > 0)));
            if ($ids) {
                $ph = implode(',', array_fill(0, count($ids), '?'));
                $this->db->prepare("DELETE FROM khach_san_tien_ich WHERE khach_san_id=? AND tien_ich_id NOT IN ({$ph})")->execute(array_merge([$ksId], $ids));
            } else {
                $this->db->prepare("DELETE FROM khach_san_tien_ich WHERE khach_san_id=?")->execute([$ksId]);
            }
            if ($ids) {
                $vals = implode(',', array_fill(0, count($ids), "(?,?)"));
                $params = [];
                foreach ($ids as $id) { $params[] = $ksId; $params[] = (int)$id; }
                $this->db->prepare("INSERT IGNORE INTO khach_san_tien_ich(khach_san_id,tien_ich_id) VALUES {$vals}")->execute($params);
            }
            $selected = array_values(array_intersect($ids, array_map('intval', $verifiedIds)));
            if ($selected) {
                $ph = implode(',', array_fill(0, count($selected), '?'));
                $this->db->prepare("UPDATE khach_san_tien_ich SET trang_thai='chua_xac_minh', nguon_xac_minh=NULL, xac_minh_luc=NULL WHERE khach_san_id=? AND tien_ich_id NOT IN ({$ph})")->execute(array_merge([$ksId], $selected));
            } else {
                $this->db->prepare("UPDATE khach_san_tien_ich SET trang_thai='chua_xac_minh', nguon_xac_minh=NULL, xac_minh_luc=NULL WHERE khach_san_id=?")->execute([$ksId]);
            }
            if ($source !== null && safe_web_url($source) !== null && $verifiedIds) {
                $selected = array_values(array_intersect($ids, array_map('intval', $verifiedIds)));
                if ($selected) {
                    $ph = implode(',', array_fill(0, count($selected), '?'));
                    $this->db->prepare("UPDATE khach_san_tien_ich SET trang_thai='da_xac_minh', nguon_xac_minh=?, xac_minh_luc=NOW() WHERE khach_san_id=? AND tien_ich_id IN ({$ph})")->execute(array_merge([$source, $ksId], $selected));
                }
            }
            if ($ownsTransaction) {
                $this->db->commit();
            }
        } catch (Throwable $e) {
            if ($ownsTransaction && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function luuKhachSanVaTienIch(?int $id, array $data, array $ids, array $verifiedIds = [], ?string $source = null): int {
        $this->db->beginTransaction();
        try {
            if ($id === null) {
                $savedId = $this->them($data);
            } else {
                $exists = $this->db->prepare("SELECT 1 FROM khach_san WHERE id = ?");
                $exists->execute([$id]);
                if (!$exists->fetchColumn()) {
                    throw new RuntimeException('Không tìm thấy khách sạn.');
                }
                $this->capNhat($id, $data);
                $savedId = $id;
            }
            $this->capNhatTienIch($savedId, $ids, $verifiedIds, $source);
            $this->db->commit();
            return $savedId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function danhSachKhuVuc(): array {
        return $this->db->query("SELECT * FROM khu_vuc WHERE trang_thai=1 ORDER BY thu_tu ASC")->fetchAll();
    }

    public function danhSachTinh(): array {
        return $this->db->query("SELECT * FROM tinh WHERE trang_thai=1 ORDER BY thu_tu ASC, ten ASC")->fetchAll();
    }

    public function danhSachLoaiHinh(): array {
        return $this->db->query("SELECT * FROM loai_hinh WHERE trang_thai=1")->fetchAll();
    }

    public function danhSachTienIch(): array {
        return $this->db->query(
            "SELECT DISTINCT ti.* FROM tien_ich ti
             JOIN khach_san_tien_ich kti ON kti.tien_ich_id = ti.id
             JOIN khach_san ks ON ks.id = kti.khach_san_id
             WHERE kti.trang_thai = 'da_xac_minh'
               AND COALESCE(kti.nguon_xac_minh, '') != ''
               AND ks.hien_thi = 1
               AND ks.thong_tin_trang_thai = 'da_xac_minh'
             ORDER BY ti.ten ASC"
        )->fetchAll();
    }

    public function danhSachTienIchAdmin(): array {
        return $this->db->query("SELECT * FROM tien_ich ORDER BY ten ASC")->fetchAll();
    }

    public function noiBatTrangChu(int $limit = 8): array {
        $ratingCondition = $this->recommendationRatingCondition();
        $st = $this->db->prepare(
            "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh,
                    COALESCE(AVG(IF(nd.tai_khoan_mau = 0, dg.diem, NULL)),0) AS diem_tb,
                    COUNT(DISTINCT IF(nd.tai_khoan_mau = 0, dg.id, NULL)) AS so_danh_gia
             FROM khach_san ks
             JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
             JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
             LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
             LEFT JOIN nguoi_dung nd ON nd.id = dg.nguoi_dung_id
             WHERE ks.hien_thi = 1 AND ks.thong_tin_trang_thai = 'da_xac_minh'
               AND {$ratingCondition}
               AND kv.tinh_id IN (SELECT id FROM tinh WHERE trang_thai=1)
             GROUP BY ks.id
             ORDER BY (ks.hinh_chinh_trang_thai = 'da_xac_minh') DESC, ks.google_rating DESC, diem_tb DESC, ks.luot_xem DESC, ks.id ASC
             LIMIT :limit"
        );
        $st->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function danhSachCoToaDo(array $filter = []): array {
        [$where, $params] = $this->buildWhere($filter);
        $where .= " AND ks.toa_do_trang_thai = 'da_xac_minh' AND COALESCE(ks.toa_do_nguon, '') != '' AND ks.lat BETWEEN -90 AND 90 AND ks.lon BETWEEN -180 AND 180 AND NOT (ks.lat = 0 AND ks.lon = 0)";

        $st = $this->db->prepare(
            "SELECT ks.id, ks.ten, ks.slug, ks.lat, ks.lon, ks.gia_tu, ks.gia_trang_thai,
                    kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh
             FROM khach_san ks
             JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
             JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
             WHERE {$where}"
        );
        foreach ($params as $key => $value) {
            $st->bindValue($key, $value);
        }
        $st->execute();
        return $st->fetchAll();
    }

    public function ghiLichSuXem(int $userId, int $ksId): void {
        $st = $this->db->prepare("INSERT INTO lich_su_xem (nguoi_dung_id, khach_san_id) VALUES (?, ?)");
        $st->execute([$userId, $ksId]);
    }

    public function goiYChoNguoiDung(int $userId, int $limit = 4): array {
        $ratingCondition = $this->recommendationRatingCondition();
        $st = $this->db->prepare(
            "SELECT ks.id, ks.khu_vuc_id, ks.loai_hinh_id, IF(ks.gia_trang_thai='da_xac_minh', ks.gia_tu, 0) AS gia_tu
             FROM lich_su_xem ls
             JOIN khach_san ks ON ks.id = ls.khach_san_id
             WHERE ls.nguoi_dung_id = ? AND ks.hien_thi = 1 AND ks.thong_tin_trang_thai = 'da_xac_minh'
             ORDER BY ls.xem_luc DESC, ls.id DESC
             LIMIT 10"
        );
        $st->execute([$userId]);
        $history = $st->fetchAll();
        if (!$history) {
            return [];
        }

        $limit = max(1, min(50, $limit));
        $stats = RecommendationScoring::historyStats($history);
        $viewedIds = $stats['viewedIds'];
        $kvIds = $stats['areaIds'];
        $lhIds = $stats['typeIds'];
        $avgPrice = $stats['avgPrice'];

        $kvList = implode(',', $kvIds);
        $lhList = implode(',', $lhIds);
        $notIn = implode(',', $viewedIds);

        $priceScore = $avgPrice === null
            ? ''
            : ' + (ks.gia_trang_thai = \'da_xac_minh\' AND ks.gia_tu > 0 AND ABS(CAST(ks.gia_tu AS SIGNED) - :avgPrice) < 300000)';
        $priceMatchClause = $avgPrice === null
            ? ''
            : " OR (ks.gia_trang_thai = 'da_xac_minh' AND ks.gia_tu > 0 AND ABS(CAST(ks.gia_tu AS SIGNED) - :avgPriceForMatch) < 300000)";
        $sql = "SELECT ks.*, kv.ten AS ten_khu_vuc, lh.ten AS ten_loai_hinh,
                       COALESCE(AVG(IF(nd.tai_khoan_mau = 0, dg.diem, NULL)),0) AS diem_tb,
                       COUNT(DISTINCT IF(nd.tai_khoan_mau = 0, dg.id, NULL)) AS so_danh_gia,
                       ((ks.khu_vuc_id IN ({$kvList})) * 3 +
                        (ks.loai_hinh_id IN ({$lhList})) * 2{$priceScore}) AS match_score
                FROM khach_san ks
                JOIN khu_vuc kv ON kv.id = ks.khu_vuc_id
                JOIN loai_hinh lh ON lh.id = ks.loai_hinh_id
                LEFT JOIN danh_gia dg ON dg.khach_san_id = ks.id AND dg.trang_thai = 'da_duyet'
                LEFT JOIN nguoi_dung nd ON nd.id = dg.nguoi_dung_id
             WHERE ks.hien_thi = 1 AND ks.thong_tin_trang_thai = 'da_xac_minh' AND ks.id NOT IN ({$notIn})
               AND {$ratingCondition}
               AND kv.tinh_id IN (SELECT id FROM tinh WHERE trang_thai=1)
               AND (ks.khu_vuc_id IN ({$kvList}) OR ks.loai_hinh_id IN ({$lhList}){$priceMatchClause})
                GROUP BY ks.id
                ORDER BY match_score DESC, diem_tb DESC, ks.id ASC
                LIMIT :lim";

        $st = $this->db->prepare($sql);
        if ($avgPrice !== null) $st->bindValue(':avgPrice', $avgPrice, PDO::PARAM_INT);
        if ($avgPrice !== null) $st->bindValue(':avgPriceForMatch', $avgPrice, PDO::PARAM_INT);
        $st->bindValue(':lim', $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }
}
