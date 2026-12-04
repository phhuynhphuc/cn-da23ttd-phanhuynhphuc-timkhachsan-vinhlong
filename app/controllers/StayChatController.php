<?php
declare(strict_types=1);

require_once APP . '/core/StayAdvisor.php';
require_once APP . '/core/OpenAiStayChat.php';

class StayChatController
{
    public function index(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            $this->respond(['message' => 'Hãy gửi câu hỏi từ cửa sổ tư vấn.'], 405);
            return;
        }
        $token = $_POST['_csrf'] ?? null;
        if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
            $this->respond(['message' => 'Phiên tư vấn đã hết hạn. Hãy tải lại trang.'], 403);
            return;
        }
        if (($_POST['action'] ?? '') === 'reset') {
            unset($_SESSION['stay_chat_filters'], $_SESSION['stay_chat_history'], $_SESSION['stay_chat_options']);
            $this->respond(['message' => StayAdvisor::WELCOME, 'mode' => OpenAiStayChat::fromConfig() ? 'ai' : 'local']);
            return;
        }
        $message = is_string($_POST['message'] ?? null) ? trim($_POST['message']) : '';
        if ($message === '' || strlen($message) > 2400 || !mb_check_encoding($message, 'UTF-8')
            || mb_strlen($message, 'UTF-8') > 500) {
            $this->respond(['message' => 'Hãy nhập câu hỏi từ 1 đến 500 ký tự.'], 422);
            return;
        }
        $now = time();
        $recent = array_filter($_SESSION['stay_chat_requests'] ?? [], static fn(int $time): bool => $time > $now - 60);
        if (count($recent) >= 20) {
            header('Retry-After: ' . max(1, min($recent) + 60 - $now));
            $this->respond(['message' => 'Bạn gửi câu hỏi hơi nhanh. Hãy chờ một lát rồi thử lại.'], 429);
            return;
        }
        $recent[] = $now;
        $_SESSION['stay_chat_requests'] = $recent;
        $hotelId = is_string($_POST['hotel_id'] ?? null)
            ? filter_var($_POST['hotel_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;

        try {
            $advisor = new StayAdvisor(new KhachSanModel());
            $filters = $_SESSION['stay_chat_filters'] ?? [];
            $history = $_SESSION['stay_chat_history'] ?? [];
            $options = $_SESSION['stay_chat_options'] ?? [];
            $ai = OpenAiStayChat::fromConfig();
            $reply = null;
            if ($ai) {
                $question = $this->redact($message);
                try {
                    $reply = $ai->reply($question, $history, $options, $hotelId ?: null,
                        static function (string $query, ?int $target) use ($question, $advisor, &$filters, $hotelId): array {
                            return $advisor->reply($advisor->lookupQuestion($question, $query), $filters, $target ?? ($hotelId ?: null));
                        }
                    );
                } catch (Throwable $error) {
                    error_log('VinhLongStay chat AI: ' . get_class($error) . ' (' . $error->getCode() . ')');
                }
            }
            $reply ??= $advisor->reply($message, $filters, $hotelId ?: null) + ['mode' => $ai ? 'lookup' : 'local'];
            $_SESSION['stay_chat_filters'] = $filters;
            if (isset($reply['hotels'])) {
                $_SESSION['stay_chat_options'] = array_map(static fn(array $hotel): array =>
                    ['id' => $hotel['id'], 'name' => $hotel['name']], $reply['hotels']);
            }
            if ($ai) {
                $history[] = ['role' => 'user', 'content' => $question];
                $history[] = ['role' => 'assistant', 'content' => $this->redact($reply['message'])];
                $_SESSION['stay_chat_history'] = array_slice($history, -8);
            }
            $this->respond($reply);
        } catch (Throwable $error) {
            error_log('VinhLongStay chatbot: ' . get_class($error) . ' (' . $error->getCode() . ')');
            $this->respond(['message' => 'Hiện chưa tải được thông tin tư vấn. Hãy thử lại sau.'], 503);
        }
    }

    private function respond(array $data, int $status = 200): void
    {
        http_response_code($status);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    private function redact(string $text): string
    {
        return (string)preg_replace(
            [
                '/[\pL\d.!#$%&\x27*+\/=\?^_`{|}~-]+@[\pL\d.-]+\.[\pL]{2,}/u',
                '/(?<![\pL\d])(?:\+84|0)(?:[ .-]?\d){9}(?!\d)/u',
                '/\b(otp|mã xác minh)\s*(?:(?:của mình|của tôi)\s*)?(?:(?:là|[:=])\s*)?\d{4,10}\b/iu',
                '/\b(mật khẩu|password)\s*(?:(?:của mình|của tôi)\s*)?(?:là|[:=])\s*[^\s,;]+/iu',
            ],
            ['[email]', '[số điện thoại]', '$1 [đã ẩn]', '$1 [đã ẩn]'],
            $text
        );
    }
}
