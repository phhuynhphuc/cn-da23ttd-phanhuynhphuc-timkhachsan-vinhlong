<?php
declare(strict_types=1);

// Read-only integration checks. Fixtures use derived tables, never business rows.
$_SERVER['SCRIPT_NAME'] = '/';
require __DIR__ . '/../app/core/bootstrap.php';
require __DIR__ . '/../app/models/KhachSanModel.php';

$model = new KhachSanModel();
$method = new ReflectionMethod($model, 'recommendationRatingCondition');
if (PHP_VERSION_ID < 80100) $method->setAccessible(true);
$condition = $method->invoke($model);
$source = 'https://www.google.com/maps?cid=123';
$past = date('Y-m-d H:i:s', time() - 86400);
$checks = 0;
$cases = [
    [2.99, 20, $source, $past, false],
    [3.0, 20, $source, $past, true],
    [5.0, 20, $source, $past, true],
    [5.1, 20, $source, $past, false],
    [null, 20, $source, $past, false],
    [4.2, 0, $source, $past, false],
    [4.2, 20, '', $past, false],
    [4.2, 20, 'https://www.google.com.evil.example/maps', $past, false],
    [4.2, 20, $source, null, false],
    [4.2, 20, $source, date('Y-m-d H:i:s', time() + 86400), false],
];
$statement = pdo()->prepare("SELECT COUNT(*) FROM (SELECT ? AS google_rating, ? AS google_review_count, ? AS google_source_url, ? AS google_checked_at) ks WHERE {$condition}");
foreach ($cases as [$rating, $count, $url, $checkedAt, $expected]) {
    $statement->execute([$rating, $count, $url, $checkedAt]);
    if (((int)$statement->fetchColumn() === 1) !== $expected) {
        throw new RuntimeException('Rating eligibility boundary failed: ' . json_encode([$rating, $count, $url, $checkedAt]));
    }
    $checks++;
}
$assertEligible = static function (array $rows) use (&$checks): void {
    foreach ($rows as $hotel) {
        if (!google_rating_is_verified($hotel) || (float)$hotel['google_rating'] < KhachSanModel::MIN_GOOGLE_RATING) {
            throw new RuntimeException('Ineligible hotel returned: ' . $hotel['id']);
        }
        $checks++;
    }
};
$rows = $model->danhSach([], 1, 1000);
if (count($rows) !== $model->demTong()) {
    throw new RuntimeException('Search count and list disagree');
}
$checks++;
$assertEligible($rows);
$assertEligible($model->noiBatTrangChu(100));
if ($sourceHotel = pdo()->query('SELECT * FROM khach_san WHERE hien_thi=1 LIMIT 1')->fetch()) {
    $assertEligible($model->goiY($sourceHotel, 100));
}
$userId = pdo()->query('SELECT nguoi_dung_id FROM lich_su_xem LIMIT 1')->fetchColumn();
if ($userId !== false) {
    $assertEligible($model->goiYChoNguoiDung((int)$userId, 50));
}
fwrite(STDOUT, "OK ({$checks} rating assertions)\n");
