<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/core/RecoveryCode.php';

function check(bool $condition, string $message): void {
    if (!$condition) throw new RuntimeException($message);
}
function challenge(int $expires): array {
    return ['hash' => password_hash('123456', PASSWORD_DEFAULT), 'expires' => $expires,
        'attempts' => 0, 'id' => 42, 'channel' => 'email', 'contact' => 'test@example.com', 'version' => 0];
}
$_SESSION = [];
$_SESSION['test'] = challenge(time() + 600);
check(RecoveryCode::consume('test', '123456')['id'] === 42, 'Valid code rejected');
check(RecoveryCode::consume('test', '123456') === null, 'Code reused');
$_SESSION['test'] = challenge(time() - 1);
check(RecoveryCode::consume('test', '123456') === null && !isset($_SESSION['test']), 'Expired code accepted');
$_SESSION['test'] = challenge(time() + 600);
for ($i = 0; $i < 5; $i++) check(RecoveryCode::consume('test', '000000') === null, 'Wrong code accepted');
check(!isset($_SESSION['test']), 'Attempt limit failed');
check(RecoveryCode::consume('test', '123456') === null, 'Locked code accepted');
check(RecoveryCode::vietnamesePhone('0912 345 678') === '+84912345678', 'Phone normalization failed');
check(RecoveryCode::vietnamesePhone('123') === null, 'Invalid phone accepted');
echo "PASS: single use, expiry, wrong codes, attempt limit, phone validation. No messages sent.\n";
