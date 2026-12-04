<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$_SERVER['SCRIPT_NAME'] = '/';
require dirname(__DIR__) . '/app/core/bootstrap.php';
$manifest = json_decode(file_get_contents(DB . '/hotel_verified_media.json'), true, 512, JSON_THROW_ON_ERROR);
$db = pdo();
$dryRun = in_array('--dry-run', $argv, true);
$db->beginTransaction();
$photos = $ratings = 0;
try {
    foreach ($manifest['hotels'] as $entry) {
        $query = $db->prepare('SELECT id,ten FROM khach_san WHERE slug=?');
        $query->execute([$entry['slug']]);
        $hotel = $query->fetch();
        if (!$hotel || $hotel['ten'] !== $entry['expected_name']) throw new RuntimeException('Identity mismatch: ' . $entry['slug']);
        if (isset($entry['rating'])) {
            $rating = ['google_rating'=>$entry['rating'], 'google_review_count'=>$entry['review_count'], 'google_source_url'=>$entry['google_source'], 'google_checked_at'=>$manifest['checked_at']];
            if (!google_rating_is_verified($rating)) throw new RuntimeException('Invalid Google observation: ' . $entry['slug']);
            $db->prepare('UPDATE khach_san SET google_rating=?,google_review_count=?,google_source_url=?,google_checked_at=? WHERE id=?')
                ->execute([$entry['rating'],$entry['review_count'],$entry['google_source'],$manifest['checked_at'],$hotel['id']]);
            $ratings++;
        }
        foreach ($entry['photos'] ?? [] as $index => $photo) {
            if (!preg_match('/^[a-z0-9-]+\.(jpg|webp|png)$/', $photo['file'])) throw new RuntimeException('Invalid photo filename');
            $path = 'assets/hotels/verified/' . $photo['file'];
            if (!is_file(ROOT . '/public/' . $path) || getimagesize(ROOT . '/public/' . $path) === false) throw new RuntimeException('Invalid photo: ' . $path);
            if (!safe_web_url($entry['photo_page']) || !safe_web_url($photo['url'])) throw new RuntimeException('Invalid photo source');
            $rights = 'Bản quyền thuộc khách sạn/đơn vị công bố. Ảnh lấy từ website chính thức, dùng giới thiệu cơ sở theo yêu cầu chủ dự án.';
            $existing = $db->prepare('SELECT id FROM hinh_anh WHERE khach_san_id=? AND duong_dan=?');
            $existing->execute([$hotel['id'],$path]);
            if ($photoId = $existing->fetchColumn()) {
                $db->prepare("UPDATE hinh_anh SET alt_text=?,nguon_anh=?,quyen_su_dung=?,trang_thai='da_xac_minh',xac_minh_luc=?,thu_tu=? WHERE id=?")
                    ->execute([$photo['alt'],$entry['photo_page'],$rights,$manifest['checked_at'],$index,$photoId]);
            } else {
                $db->prepare("INSERT INTO hinh_anh(khach_san_id,duong_dan,alt_text,nguon_anh,quyen_su_dung,trang_thai,xac_minh_luc,thu_tu) VALUES(?,?,?,?,?,'da_xac_minh',?,?)")
                    ->execute([$hotel['id'],$path,$photo['alt'],$entry['photo_page'],$rights,$manifest['checked_at'],$index]);
            }
            if ($index === 0) {
                $db->prepare("UPDATE khach_san SET hinh_chinh=?,hinh_chinh_nguon=?,hinh_chinh_quyen=?,hinh_chinh_trang_thai='da_xac_minh' WHERE id=?")
                    ->execute([$path,$entry['photo_page'],$rights,$hotel['id']]);
            }
            $photos++;
        }
    }
    if ($dryRun) $db->rollBack(); else $db->commit();
    echo ($dryRun ? 'DRY RUN' : 'IMPORTED') . ": {$ratings} Google ratings, {$photos} photos.\n";
} catch (Throwable $error) {
    if ($db->inTransaction()) $db->rollBack();
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
}
