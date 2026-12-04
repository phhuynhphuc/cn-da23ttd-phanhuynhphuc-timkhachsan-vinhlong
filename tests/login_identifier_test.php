<?php
declare(strict_types=1);

// Isolated account lookup checks; no local or hosting records are changed.
function pdo(): PDO {
    static $db;
    if (!$db) {
        $db = new PDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $db->exec('CREATE TABLE nguoi_dung (
            id INTEGER PRIMARY KEY, ho_ten TEXT COLLATE NOCASE,
            email TEXT COLLATE NOCASE UNIQUE, vai_tro TEXT,
            hoat_dong INTEGER DEFAULT 1, da_xoa_luc TEXT NULL
        )');
    }
    return $db;
}
require dirname(__DIR__) . '/app/models/NguoiDungModel.php';
$insert = pdo()->prepare('INSERT INTO nguoi_dung (id,ho_ten,email,vai_tro,hoat_dong,da_xoa_luc) VALUES (?,?,?,?,?,?)');
foreach ([
    [1, 'php', 'person@example.test', 'user', 1, null],
    [2, 'Same name', 'first@example.test', 'user', 1, null],
    [3, 'Same name', 'second@example.test', 'user', 0, null],
    [4, 'Administrator', 'admin@vinhlong.local', 'admin', 1, null],
    [5, 'Deleted', 'deleted@example.test', 'user', 1, '2026-12-03'],
    [6, 'php', 'old@example.test', 'user', 1, '2026-12-03'],
    [7, 'Locked', 'locked@example.test', 'user', 0, null],
] as $row) $insert->execute($row);
$model = new NguoiDungModel();
$checks = [
    'unique name' => ($model->timDangNhap(' php ')['id'] ?? null) === 1,
    'email' => ($model->timDangNhap(' PERSON@example.test ')['id'] ?? null) === 1,
    'duplicate name rejected even when one account is locked' => $model->timDangNhap('Same name') === null,
    'duplicate names can still use email' => ($model->timDangNhap('first@example.test')['id'] ?? null) === 2,
    'admin alias' => ($model->timDangNhap(' ADMIN ')['id'] ?? null) === 4,
    'deleted name excluded' => $model->timDangNhap('Deleted') === null,
    'deleted email excluded' => $model->timDangNhap('deleted@example.test') === null,
    'locked status retained for authentication' => ($model->timDangNhap('Locked')['hoat_dong'] ?? null) === 0,
    'empty rejected' => $model->timDangNhap(' ') === null,
    'SQL input treated as data' => $model->timDangNhap("' OR 1=1 --") === null,
];
foreach ($checks as $name => $passed) {
    if (!$passed) { fwrite(STDERR, "FAIL: $name\n"); exit(1); }
}
echo count($checks) . " login identifier checks passed.\n";
