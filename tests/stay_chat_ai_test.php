<?php
declare(strict_types=1);

require __DIR__ . '/../app/core/bootstrap.php';
require APP . '/models/KhachSanModel.php';
require APP . '/core/StayAdvisor.php';
require APP . '/core/OpenAiStayChat.php';

class MockStayChat extends OpenAiStayChat
{
    public array $requests = [];

    public function __construct(private array $outputs)
    {
        parent::__construct('unused-in-tests', 'test-model');
    }

    protected function request(array $payload): ?array
    {
        $this->requests[] = $payload;
        return array_shift($this->outputs);
    }
}

function check(bool $value, string $message): void
{
    if (!$value) throw new RuntimeException($message);
}

$textOutput = [[
    'type' => 'message', 'role' => 'assistant',
    'content' => [['type' => 'output_text', 'text' => 'Bạn muốn ưu tiên gần trường hay giá thấp hơn?']],
]];
$toolOutput = [[
    'type' => 'function_call', 'name' => 'tra_cuu_luu_tru', 'call_id' => 'call_test',
    'arguments' => '{"question":"tiện ích","hotel_id":12}',
]];
$history = [
    ['role' => 'user', 'content' => 'Mình đi công tác.'],
    ['role' => 'assistant', 'content' => 'Bạn muốn ở khu vực nào?'],
];

$bot = new MockStayChat([$textOutput]);
$askForDetails = $bot->reply('Chưa chắc mình muốn ở đâu', $history, [], null, static function (): array {
    throw new RuntimeException('Clarification should not call the lookup');
});
check($askForDetails['mode'] === 'ai', 'Direct AI reply missing');
check($bot->requests[0]['store'] === false, 'API conversation storage must be disabled');
check($bot->requests[0]['input'][0] === $history[0], 'Past conversation was not passed to the model');

$bot = new MockStayChat([$toolOutput, $textOutput]);
$results = $bot->reply('Chỗ thứ hai có hồ bơi không?', $history, [
    ['id' => 7, 'name' => 'Hotel A'],
    ['id' => 12, 'name' => 'Hotel B'],
], null, static function (string $query, ?int $id): array {
    check($id === 12 && $query === 'tiện ích', 'Follow-up used the wrong hotel or lookup');
    return ['message' => 'Thông tin đã xác minh', 'links' => [['label' => 'Xem chi tiết', 'url' => '/index.php?page=hotel&id=12']]];
});
check($results['mode'] === 'ai' && count($results['links']) === 1, 'AI must keep the local link');
$second = $bot->requests[1];
$functionResult = $second['input'][count($second['input']) - 1];
check($functionResult['call_id'] === 'call_test' && $second['tool_choice'] === 'none', 'Function result must be attached to the call and finish the turn');
check(str_contains($functionResult['output'], 'Thông tin đã xác minh'), 'Model received no lookup evidence');

$bot = new MockStayChat([$toolOutput, null]);
$fallback = $bot->reply('Khách sạn đó thế nào?', [], [], null, static function (string $query, ?int $id): array {
    check($id === null, 'Tool request may not select an unknown hotel ID');
    return ['message' => 'Kết quả tra cứu'];
});
check($fallback === ['message' => 'Kết quả tra cứu', 'mode' => 'lookup'], 'The local reply must survive an API failure');

$bot = new MockStayChat([null]);
check($bot->reply('Xin chào', [], [], null, static fn(): array => []) === null, 'API failure must let the controller fall back');

$advisor = new StayAdvisor(new class extends KhachSanModel {
    public function __construct()
    {
    }
});
$original = 'còn gần trường đại học trà vinh thì sao';
check($advisor->lookupQuestion($original, 'ở Trà Vinh') === $original, 'AI must not replace a specific landmark with a region');
check($advisor->lookupQuestion('còn gần đó thì sao', 'gần Ao Bà Om') === 'gần Ao Bà Om', 'Contextual landmark resolution was discarded');
echo "OK: AI chat history, tool lookup, local links, landmark and fallback\n";
