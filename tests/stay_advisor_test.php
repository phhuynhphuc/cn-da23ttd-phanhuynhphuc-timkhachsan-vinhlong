<?php
declare(strict_types=1);

require __DIR__ . '/../app/core/bootstrap.php';
require APP . '/models/KhachSanModel.php';
require APP . '/core/StayAdvisor.php';

function check(bool $passed, string $message): void
{
    if (!$passed) throw new RuntimeException($message);
}

$advisor = new StayAdvisor(new KhachSanModel());
$filters = ['tinh' => 2];
$near = $advisor->reply('còn gần trường đại học trà vinh thì sao', $filters);
check($filters === ['diem_den' => 'dai-hoc-tra-vinh'], 'Campus should replace the previous region');
check(str_contains($near['message'], 'Trường Đại học Trà Vinh (Khu I)'), 'Reply should name the campus');
parse_str(parse_url($near['links'][0]['url'], PHP_URL_QUERY), $search);
check($search['diem_den'] === 'dai-hoc-tra-vinh' && $search['sort'] === 'distance', 'Full results should preserve the campus and sort');

$distances = array_column($near['hotels'], 'distance');
$sorted = $distances;
sort($sorted, SORT_NUMERIC);
check($sorted === $distances, 'Results must be sorted nearest first');
foreach ($distances as $distance) {
    check($distance !== null && $distance <= 5, 'Returned hotel must have coordinates within 5 km of campus');
}

$advisor->reply('quanh TVU, dưới 500k', $filters);
check($filters === ['diem_den' => 'dai-hoc-tra-vinh', 'gia_max' => 500000], 'Alias should support a budget follow-up');
$previous = $filters;
foreach (['gần Đại học Trà Vinh cơ sở 2', 'gần bệnh viện ở Trà Vinh'] as $question) {
    $unknown = $advisor->reply($question, $filters);
    check(empty($unknown['hotels']) && str_contains($unknown['message'], 'chưa xác định'), 'Unknown landmarks need clarification');
}
check($filters === $previous, 'An unresolved landmark must not overwrite the active criteria');

$advisor->reply('Homestay gần Cù lao An Bình', $filters);
check($filters['diem_den'] === 'an-binh', 'Existing destinations should still work');
foreach (['cách đặt phòng', 'hủy đặt phòng', 'trạng thái đặt phòng'] as $question) {
    $reply = $advisor->reply($question, $filters);
    check(str_contains($reply['message'], 'liên hệ trực tiếp'), 'Booking questions should direct visitors to the property');
    foreach ($reply['links'] ?? [] as $link) {
        check(!str_contains($link['url'], 'page=booking') && !str_contains($link['url'], '#dat-phong'), 'Do not link to removed booking pages');
    }
}
echo "OK: chatbot landmark, distance sort, follow-up, clarification and direct-contact guidance\n";
