<?php
declare(strict_types=1);

class RecoveryCode
{
    public static function vietnamesePhone(string $input): ?string
    {
        $phone = preg_replace('/[ .()-]/', '', $input);
        if (!preg_match('/\A(?:0|\+84)([35789]\d{8})\z/', $phone, $matches)) {
            return null;
        }
        return '+84' . $matches[1];
    }

    private static function setting(string $envKey, string $configKey): string
    {
        $env = getenv($envKey);
        if (is_string($env) && trim($env) !== '') {
            return trim($env);
        }
        $value = $GLOBALS['config']['recovery'][$configKey] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    public static function isConfigured(string $channel): bool
    {
        if (!function_exists('curl_version') || !function_exists('curl_init')) return false;
        $protocols = curl_version()['protocols'] ?? [];
        if ($channel === 'email') {
            $sender = self::setting('RECOVERY_GMAIL_USER', 'gmail_user');
            $password = str_replace(' ', '', self::setting('RECOVERY_GMAIL_APP_PASSWORD', 'gmail_app_password'));
            return in_array('smtps', $protocols, true)
                && filter_var($sender, FILTER_VALIDATE_EMAIL) !== false && $password !== '';
        }
        if ($channel !== 'sms' || !in_array('https', $protocols, true)) return false;
        $sid = self::setting('RECOVERY_TWILIO_ACCOUNT_SID', 'twilio_account_sid');
        $token = self::setting('RECOVERY_TWILIO_AUTH_TOKEN', 'twilio_auth_token');
        $service = self::setting('RECOVERY_TWILIO_MESSAGING_SERVICE_SID', 'twilio_messaging_service_sid');
        return preg_match('/\AAC[a-f0-9]{32}\z/i', $sid) === 1 && $token !== ''
            && preg_match('/\AMG[a-f0-9]{32}\z/i', $service) === 1;
    }

    public static function reservePhonePasswordCheck(int $accountId): bool
    {
        return self::claim(['phone-password:' . $accountId => 15]);
    }

    public static function reserve(string $channel, string $contact, ?int $accountId = null): bool
    {
        $limits = ['ip:' . ($_SERVER['REMOTE_ADDR'] ?? '') => 10];
        if ($accountId !== null) {
            $limits['account:' . $accountId] = 60;
        }
        $limits[$channel . ':' . $contact] = 60;
        return self::claim($limits);
    }

    private static function claim(array $limits): bool
    {
        $db = pdo();
        $now = time();
        if (random_int(1, 100) === 1) {
            $db->prepare('DELETE FROM gioi_han_gui_ma WHERE gui_lai_sau < ? LIMIT 5000')
                ->execute([$now - 3600]);
        }

        $insert = $db->prepare('INSERT IGNORE INTO gioi_han_gui_ma (khoa, gui_lai_sau) VALUES (?, 0)');
        $claim = $db->prepare('UPDATE gioi_han_gui_ma SET gui_lai_sau=? WHERE khoa=? AND gui_lai_sau<=?');
        foreach ($limits as $key => $seconds) {
            $hash = hash('sha256', $key);
            $insert->execute([$hash]);
            $claim->execute([$now + $seconds, $hash, $now]);
            if ($claim->rowCount() !== 1) return false;
        }
        return true;
    }

    public static function issue(string $slot, string $channel, string $contact, ?array $account): bool
    {
        $code = (string)random_int(100000, 999999);
        $challenge = [
            'hash' => password_hash($code, PASSWORD_DEFAULT),
            'channel' => $channel,
            'contact' => $contact,
            'id' => (int)($account['id'] ?? 0),
            'version' => (int)($account['phien_ban_xac_thuc'] ?? 0),
            'expires' => time() + 600,
            'attempts' => 0,
        ];
        if ($account === null) {
            $_SESSION[$slot] = $challenge;
            return false;
        }
        if (!self::deliver($channel, $contact, $code)) {
            if (($_SESSION[$slot]['contact'] ?? null) !== $contact) unset($_SESSION[$slot]);
            return false;
        }
        $_SESSION[$slot] = $challenge;
        return true;
    }

    public static function consume(string $slot, string $code): ?array
    {
        $challenge = $_SESSION[$slot] ?? null;
        if (!$challenge || $challenge['expires'] <= time()) {
            unset($_SESSION[$slot]);
            return null;
        }
        if (preg_match('/\A\d{6}\z/', $code) && password_verify($code, $challenge['hash'])) {
            unset($_SESSION[$slot]);
            return $challenge;
        }
        if (++$_SESSION[$slot]['attempts'] >= 5) {
            unset($_SESSION[$slot]);
        }
        return null;
    }

    private static function deliver(string $channel, string $contact, string $code): bool
    {
        if (!function_exists('curl_init')) return false;

        $body = "VinhLongStay: Ma xac minh cua ban la {$code}. Ma het han sau 10 phut.";
        if ($channel === 'email') {
            $sender = self::setting('RECOVERY_GMAIL_USER', 'gmail_user');
            $password = str_replace(' ', '', self::setting('RECOVERY_GMAIL_APP_PASSWORD', 'gmail_app_password'));
            if (!filter_var($sender, FILTER_VALIDATE_EMAIL)
                || !filter_var($contact, FILTER_VALIDATE_EMAIL) || $password === '') return false;

            $curl = curl_init('smtps://smtp.gmail.com:465');
            $message = "From: VinhLongStay <{$sender}>\r\nTo: <{$contact}>\r\n"
                . "Date: " . date(DATE_RFC2822) . "\r\nSubject: VinhLongStay - Ma xac minh\r\n"
                . "Content-Type: text/plain; charset=UTF-8\r\n\r\n{$body}\r\n";
            curl_setopt_array($curl, [
                CURLOPT_USERPWD => $sender . ':' . $password,
                CURLOPT_MAIL_FROM => '<' . $sender . '>',
                CURLOPT_MAIL_RCPT => ['<' . $contact . '>'],
                CURLOPT_UPLOAD => true,
                CURLOPT_INFILESIZE => strlen($message),
                CURLOPT_READFUNCTION => static function ($handle, $stream, int $length) use (&$message): string {
                    $chunk = substr($message, 0, $length);
                    $message = substr($message, strlen($chunk));
                    return $chunk;
                },
            ]);
        } else {
            $sid = self::setting('RECOVERY_TWILIO_ACCOUNT_SID', 'twilio_account_sid');
            $token = self::setting('RECOVERY_TWILIO_AUTH_TOKEN', 'twilio_auth_token');
            $service = self::setting('RECOVERY_TWILIO_MESSAGING_SERVICE_SID', 'twilio_messaging_service_sid');
            if (!preg_match('/\AAC[a-f0-9]{32}\z/i', $sid) || $token === '' || $service === '') return false;

            $curl = curl_init("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json");
            curl_setopt_array($curl, [
                CURLOPT_USERPWD => $sid . ':' . $token,
                CURLOPT_POSTFIELDS => http_build_query([
                    'To' => $contact,
                    'MessagingServiceSid' => $service,
                    'Body' => $body,
                ]),
            ]);
        }
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 12,
        ]);
        $result = curl_exec($curl);
        $status = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        if ($result !== false && $status === ($channel === 'email' ? 250 : 201)) return true;

        error_log(sprintf('VinhLongStay: recovery delivery failed (%s, cURL %d, status %d)', $channel, curl_errno($curl), $status));
        return false;
    }
}
