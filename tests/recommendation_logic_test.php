<?php
declare(strict_types=1);

$_SERVER['SCRIPT_NAME'] = '/';
require __DIR__ . '/../app/core/bootstrap.php';
require APP . '/models/KhachSanModel.php';
require APP . '/models/DanhGiaModel.php';

function check(bool $ok, string $message): void {
    if (!$ok) throw new RuntimeException($message);
}

$model = new KhachSanModel();
$all = $model->danhSach([], 1, max(1, $model->demTong()));
check(count($all) >= 2, 'Import at least two eligible demo hotels first.');
$ids = static fn(array $rows): array => array_map('intval', array_column($rows, 'id'));
$price = static fn(array $h): int => $h['gia_trang_thai'] === 'da_xac_minh' ? (int)$h['gia_tu'] : 0;
$slots = 0;
$distinct = [];
foreach ($all as $source) {
    $expected = [];
    foreach ($all as $candidate) {
        if ($source['id'] === $candidate['id']) continue;
        $score = RecommendationScoring::score((int)$source['khu_vuc_id'], (int)$source['loai_hinh_id'], $price($source),
            (int)$candidate['khu_vuc_id'], (int)$candidate['loai_hinh_id'], $price($candidate), 200000);
        if ($score < 2) continue;
        $expected[] = ['id' => $candidate['id'], 'rank' => [-$score, -(float)$candidate['diem_tb'], (int)$candidate['id']]];
    }
    usort($expected, static fn($a, $b) => $a['rank'] <=> $b['rank']);
    $actual = $ids($model->goiY($source));
    check($actual === $ids(array_slice($expected, 0, 4)), 'Unexpected top four for ' . $source['slug']);
    $slots += count($actual);
    foreach ($actual as $id) $distinct[$id] = true;
    $previous = 0;
    foreach ($model->ganDay($source) as $neighbor) {
        $distance = (float)$neighbor['distance_km'];
        check($neighbor['id'] !== $source['id'] && $distance >= $previous && $distance <= 20,
            'Nearby list mismatch for ' . $source['slug']);
        $previous = $distance;
    }
}

foreach (DestinationCatalog::all() as $place) {
    if (!isset($place['lat'], $place['lon'])) continue;
    $filter = ['near_lat'=>$place['lat'], 'near_lon'=>$place['lon'], 'radius_km'=>30];
    $rows = $model->danhSach($filter, 1, count($all));
    check(count($rows) === $model->demTong($filter), 'Destination count mismatch');
    $previous = 0;
    foreach ($rows as $row) {
        $distance = (float)$row['distance_km'];
        check($previous <= $distance && $distance <= 30 && !empty($row['toa_do_nguon']), 'Distance or source mismatch');
        $previous = $distance;
    }
    echo $place['id'], ' ', count($rows), " within 30 km\n";
}

$areas = array_values(array_unique(array_column($all, 'khu_vuc_id')));
check(count($areas) >= 2, 'Need demo hotels in two areas');
foreach ([$areas[0], $areas[1], $areas[0]] as $area) {
    $_SESSION['hotel_searches'][] = ['khu_vuc'=>$area];
    check($model->goiYTimKiem(1)[0]['khu_vuc_id'] === $area, 'History ranking mismatch');
}
unset($_SESSION['hotel_searches']);

// Connection-local fixtures shadow the real tables. No account or review is written to disk by the app.
$db = pdo();
foreach (['lich_su_xem', 'danh_gia'] as $table) {
    $db->exec("CREATE TEMPORARY TABLE test_fixture LIKE {$table}");
    $db->exec("ALTER TABLE test_fixture RENAME TO {$table}");
}
$hotel = (int)$all[0]['id'];
$user = 1;
check($model->goiYChoNguoiDung($user) === [], 'Empty view history');
$model->ghiLichSuXem($user, $hotel);
$suggestions = $ids($model->goiYChoNguoiDung($user));
check($suggestions !== [] && !in_array($hotel, $suggestions, true), 'Viewed hotel recommended again');
$reviews = new DanhGiaModel();
check($reviews->them($hotel, $user, 4, 'Temporary review'), 'First review');
check(!$reviews->them($hotel, $user, 4, 'Temporary duplicate'), 'Duplicate review');
check($reviews->layTheoKhachSan($hotel) === [], 'Pending review visible');

// Exercise the SQL price bonus even if the demo catalog has no verified prices.
$db->exec('CREATE TEMPORARY TABLE price_fixture LIKE khach_san');
$candidate = (int)$all[1]['id'];
$db->prepare('INSERT INTO price_fixture SELECT * FROM khach_san WHERE id IN (?, ?)')
    ->execute([$hotel, $candidate]);
$db->exec('ALTER TABLE price_fixture RENAME TO khach_san');
$setPrice = $db->prepare("UPDATE khach_san SET gia_tu=?, gia_trang_thai=?, khu_vuc_id=?, loai_hinh_id=? WHERE id=?");
$setPrice->execute([500000, 'da_xac_minh', $all[0]['khu_vuc_id'], $all[0]['loai_hinh_id'], $hotel]);
$source = $model->timTheoId($hotel);
foreach ([
    [699999, 'da_xac_minh', 6, 6], [700000, 'da_xac_minh', 5, 6],
    [800000, 'da_xac_minh', 5, 5], [500000, 'chua_xac_minh', 5, 5],
] as [$amount, $status, $similarScore, $historyScore]) {
    $setPrice->execute([$amount, $status, $source['khu_vuc_id'], $source['loai_hinh_id'], $candidate]);
    $similar = array_column($model->goiY($source, count($all)), 'score', 'id');
    $personal = array_column($model->goiYChoNguoiDung($user, 50), 'match_score', 'id');
    check((int)($similar[$candidate] ?? -1) === $similarScore, 'Similar price boundary');
    check((int)($personal[$candidate] ?? -1) === $historyScore, 'View history price boundary');
}
printf("OK: %d sources, %d recommendation slots, %d distinct recommended hotels\n", count($all), $slots, count($distinct));
