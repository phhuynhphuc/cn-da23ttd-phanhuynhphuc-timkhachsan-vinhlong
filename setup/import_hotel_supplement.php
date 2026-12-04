<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$_SERVER['SCRIPT_NAME'] = '/';
require dirname(__DIR__) . '/app/core/bootstrap.php';
$rows = json_decode(file_get_contents(DB . '/hotel_media_supplement.json'), true, 512, JSON_THROW_ON_ERROR);
$dryRun = in_array('--dry-run', $argv, true);
$db = pdo();
$db->beginTransaction();
try {
    $before = [];
    foreach ($rows as $row) {
        $query = $db->prepare('SELECT * FROM khach_san WHERE slug=? FOR UPDATE');
        $query->execute([$row['slug']]);
        $hotel = $query->fetch();
        if (!$hotel || !$hotel['hien_thi']) throw new RuntimeException('Missing or hidden property: ' . $row['slug']);
        $before[] = $hotel;
        $path = 'assets/hotels/verified/' . $row['file'];
        if (basename($row['file']) !== $row['file'] || !is_file(ROOT . '/public/' . $path) || !getimagesize(ROOT . '/public/' . $path)) throw new RuntimeException('Invalid image');
        if (!safe_web_url($row['source']) || !safe_web_url($row['image_url'])) throw new RuntimeException('Invalid source');
        $db->prepare("UPDATE khach_san SET hinh_chinh=?,hinh_chinh_nguon=?,hinh_chinh_quyen=?,hinh_chinh_trang_thai='da_xac_minh',mo_ta=?,dia_chi=?,thong_tin_nguon=?,thong_tin_xac_minh_luc=? WHERE id=?")
            ->execute([$path,$row['source'],$row['rights'],$row['description'],$row['address'] ?? $hotel['dia_chi'],$row['source'],$row['checked_at'],$hotel['id']]);
        $query = $db->prepare('SELECT id FROM hinh_anh WHERE khach_san_id=? AND duong_dan=?');
        $query->execute([$hotel['id'],$path]);
        if (!$query->fetchColumn()) {
            $db->prepare("INSERT INTO hinh_anh(khach_san_id,duong_dan,alt_text,nguon_anh,quyen_su_dung,trang_thai,xac_minh_luc,thu_tu) VALUES(?,?,?,?,?,'da_xac_minh',?,0)")
                ->execute([$hotel['id'],$path,$hotel['ten'],$row['source'],$row['rights'],$row['checked_at']]);
        }
        if (isset($row['rating'])) {
            if (!google_rating_is_verified(['google_rating'=>$row['rating'],'google_review_count'=>$row['review_count'],'google_source_url'=>$row['source'],'google_checked_at'=>$row['checked_at']])) throw new RuntimeException('Invalid Google rating');
            $db->prepare('UPDATE khach_san SET google_rating=?,google_review_count=?,google_source_url=?,google_checked_at=? WHERE id=?')
                ->execute([$row['rating'],$row['review_count'],$row['source'],$row['checked_at'],$hotel['id']]);
        }
        if (isset($row['lat'],$row['lon'])) {
            if (valid_coord((float)$row['lat'],-90,90) === null || valid_coord((float)$row['lon'],-180,180) === null) throw new RuntimeException('Invalid coordinates');
            $db->prepare("UPDATE khach_san SET lat=?,lon=?,toa_do_trang_thai='da_xac_minh',toa_do_nguon=? WHERE id=?")
                ->execute([$row['lat'],$row['lon'],$row['source'],$hotel['id']]);
        }
    }
    if ($dryRun) {
        $db->rollBack();
    } else {
        $backupDir = DB . '/backups';
        if (!is_dir($backupDir)) mkdir($backupDir, 0777, true);
        if (file_put_contents($backupDir . '/before_media_supplement_' . date('Ymd_His') . '.json', json_encode($before, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) === false) throw new RuntimeException('Backup failed');
        $db->commit();
    }
    echo ($dryRun ? 'DRY RUN: ' : 'IMPORTED: ') . count($rows) . " properties\n";
} catch (Throwable $error) {
    if ($db->inTransaction()) $db->rollBack();
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
}
