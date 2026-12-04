<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require dirname(__DIR__) . '/config/config.php';
$local = dirname(__DIR__) . '/config/local.php';
if (is_file($local)) {
    $config = array_replace_recursive($config, require $local);
}
require dirname(__DIR__) . '/app/core/RecoveryCode.php';

// Check configuration only: never print secrets or send messages.
$ok = true;
foreach (['email', 'sms'] as $channel) {
    $ready = RecoveryCode::isConfigured($channel);
    echo strtoupper($channel) . ': ' . ($ready ? 'CONFIGURED' : 'MISSING CONFIGURATION OR CURL PROTOCOL') . PHP_EOL;
    $ok = $ok && $ready;
}
echo 'This checks local settings only; delivery has not been tested.' . PHP_EOL;
exit($ok ? 0 : 1);
