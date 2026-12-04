<?php
declare(strict_types=1);

// Copy to local.php; use separate credentials for each environment.
return [
    'db' => [
        'host' => 'localhost',
        'name' => 'vinhlong_hotel',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'stay_chat_ai' => [
        'api_key' => '',
        'daily_requests' => 120,
    ],
    'recovery' => [
        'gmail_user' => '',
        'gmail_app_password' => '',
        'twilio_account_sid' => '',
        'twilio_auth_token' => '',
        'twilio_messaging_service_sid' => '',
    ],
];
