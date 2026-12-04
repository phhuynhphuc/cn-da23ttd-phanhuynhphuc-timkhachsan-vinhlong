<?php
declare(strict_types=1);

// CLI-only smoke tests for pure bootstrap helpers. No database connection is made.
$_SERVER['SCRIPT_NAME'] = '/';
require __DIR__ . '/../app/core/bootstrap.php';

$checks = 0;
$assertSame = static function (mixed $expected, mixed $actual, string $label) use (&$checks): void {
    if ($expected !== $actual) {
        throw new RuntimeException($label . ': expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
    $checks++;
};

$assertSame('&lt;&amp;&quot;&#039;', e('<&"\''), 'HTML escaping');
$assertSame(null, DestinationCatalog::find('da-nang'), 'reject a destination outside the curated province catalog');
$assertSame(null, DestinationCatalog::find('https://example.com'), 'reject arbitrary external destination input');
$anBinhPlace = DestinationCatalog::find('an-binh');
$assertSame([7], DestinationCatalog::areaIds($anBinhPlace, [['id'=>7,'ten'=>'Long Hồ'],['id'=>8,'ten'=>'Đà Nẵng']]), 'destination filter selects only matching hotel areas');
$assertSame([], DestinationCatalog::areaIds($anBinhPlace, [['id'=>8,'ten'=>'Đà Nẵng']]), 'missing destination areas do not fall back to all hotels');
$mapQuery = [];
parse_str((string)parse_url(DestinationCatalog::mapUrl($anBinhPlace, true), PHP_URL_QUERY), $mapQuery);
$assertSame('embed', $mapQuery['output'] ?? null, 'destination map uses embedded map mode');
$assertSame($anBinhPlace['query'], $mapQuery['q'] ?? null, 'embedded map uses the curated destination query');
$assertSame([], PublicationValidator::errors(['ten' => 'T', 'dia_chi' => 'A', 'khu_vuc_id' => 1, 'loai_hinh_id' => 2, 'gia_tu' => 1]), 'complete listing can publish');
$assertSame(['tên', 'địa chỉ', 'khu vực', 'loại hình'], PublicationValidator::errors(['ten' => ' ', 'dia_chi' => '', 'khu_vuc_id' => 0, 'loai_hinh_id' => 0, 'gia_tu' => 0]), 'publication requires identity and location fields');
$assertSame([], PublicationValidator::errors(['ten' => 'T', 'dia_chi' => 'A', 'khu_vuc_id' => 1, 'loai_hinh_id' => 2, 'gia_tu' => 0]), 'unknown price is allowed and displayed as unavailable');
$assertSame(0, RecommendationScoring::priceBonus(0, 100000, 200000), 'unknown source price');
$assertSame(0, RecommendationScoring::priceBonus(100000, 0, 200000), 'unknown candidate price');
$assertSame(1, RecommendationScoring::priceBonus(100000, 299999, 200000), 'price difference below threshold');
$assertSame(0, RecommendationScoring::priceBonus(100000, 300000, 200000), 'price difference at threshold');
$assertSame(6, RecommendationScoring::score(1, 2, 100000, 1, 2, 299999, 200000), 'matching area, type, and price');
$assertSame(5, RecommendationScoring::score(1, 2, 100000, 1, 2, 300000, 200000), 'price bonus excluded at threshold');
$assertSame(['viewedIds' => [], 'areaIds' => [], 'typeIds' => [], 'avgPrice' => null], RecommendationScoring::historyStats([]), 'empty history');
$stats = RecommendationScoring::historyStats([
    ['id' => '4', 'khu_vuc_id' => '0', 'loai_hinh_id' => '2', 'gia_tu' => '100'],
    ['id' => 4, 'khu_vuc_id' => 0, 'loai_hinh_id' => 2, 'gia_tu' => '0'],
    ['id' => 5, 'khu_vuc_id' => 3, 'loai_hinh_id' => 1, 'gia_tu' => '-10'],
    ['id' => 6, 'khu_vuc_id' => 3, 'loai_hinh_id' => 2, 'gia_tu' => '0'],
]);
$assertSame([0 => 4, 2 => 5, 3 => 6], $stats['viewedIds'], 'unique integer viewed IDs');
$assertSame([0 => 0, 2 => 3], $stats['areaIds'], 'zero area ID retained');
$assertSame([0 => 2, 2 => 1], $stats['typeIds'], 'duplicate type IDs removed');
$assertSame(100, $stats['avgPrice'], 'only positive history prices');
$assertSame(null, RecommendationScoring::historyStats([
    ['id' => 1, 'khu_vuc_id' => 1, 'loai_hinh_id' => 1, 'gia_tu' => 0],
    ['id' => 2, 'khu_vuc_id' => 1, 'loai_hinh_id' => 1, 'gia_tu' => -10],
])['avgPrice'], 'only unknown history prices');
$assertSame(1, RecommendationScoring::historyStats([
    ['id' => 1, 'khu_vuc_id' => 1, 'loai_hinh_id' => 1, 'gia_tu' => 1],
    ['id' => 2, 'khu_vuc_id' => 1, 'loai_hinh_id' => 1, 'gia_tu' => 2],
])['avgPrice'], 'integer average truncates fractional part');
if (function_exists('mb_strtolower')) {
    $assertSame('vinh-long-123', make_slug('Vĩnh Long 123'), 'Vietnamese slug');
}

$assertSame('1.234.567 đ', vnd(1234567), 'Vietnamese currency formatting');
$assertSame(10.5, valid_coord(10.5, 8.0, 12.0), 'valid coordinate');
$assertSame(null, valid_coord(12.1, 8.0, 12.0), 'out-of-range coordinate');
$assertSame(null, valid_coord(null, 8.0, 12.0), 'null coordinate');
$assertSame('/images/hotel.jpg', optimized_image_url('/images/hotel.jpg', 640, 480), 'local image URL');
$assertSame('https://example.com/a.jpg', optimized_image_url('https://example.com/a.jpg', 640, 480), 'external image URL');
$assertSame('http://example.com', safe_web_url('http://example.com'), 'HTTP website URL');
$assertSame('https://example.com/path?q=1', safe_web_url('https://example.com/path?q=1'), 'HTTPS website URL');
$assertSame(null, safe_web_url('javascript:alert(1)'), 'reject javascript URL');
$assertSame(null, safe_web_url('ftp://example.com'), 'reject FTP URL');
$assertSame(null, safe_web_url('//example.com/path'), 'reject protocol-relative URL');
$assertSame(null, safe_web_url('http:///path'), 'reject missing host');
$assertSame(null, safe_web_url('http:// bad.example'), 'reject whitespace');
$assertSame(null, safe_web_url(''), 'blank website URL');
$googleObservation = ['google_rating'=>4.5,'google_review_count'=>396,'google_source_url'=>'https://www.google.com/travel/hotels/entity/example','google_checked_at'=>'2026-01-01 08:00:00'];
$assertSame(true, google_rating_is_verified($googleObservation), 'valid sourced Google observation');
$assertSame(false, google_rating_is_verified(array_replace($googleObservation, ['google_source_url'=>'https://www.google.com.evil.example/maps'])), 'reject a Google lookalike source');
$assertSame(false, google_rating_is_verified(array_replace($googleObservation, ['google_rating'=>5.1])), 'reject score above five');
$assertSame(false, google_rating_is_verified(array_replace($googleObservation, ['google_review_count'=>0])), 'a numeric rating needs reviews');
$assertSame(false, google_rating_is_verified(array_replace($googleObservation, ['google_checked_at'=>date('Y-m-d H:i:s', time()+86400)])), 'reject future Google observations');

fwrite(STDOUT, "OK ({$checks} assertions)\n");
