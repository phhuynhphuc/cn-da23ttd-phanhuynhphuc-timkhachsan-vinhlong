<?php
declare(strict_types=1);

/** Curated destinations inside Vĩnh Long; no user supplied place queries reach the map. */
final class DestinationCatalog
{
    public static function all(): array {
        $places = [
            'an-binh' => [
                'id'=>'an-binh', 'name'=>'Cù lao An Bình', 'category'=>'Sông nước & miệt vườn',
                'area'=>'An Bình · Vĩnh Long', 'areas'=>['Long Hồ', 'Xã Long Hồ', 'An Bình', 'Xã An Bình'],
                'intro'=>'Một nhịp sống chậm giữa những khu vườn xanh và dòng kênh nhỏ. Khám phá cù lao bằng đường sông, dạo đường làng và tìm một homestay để ở lại cùng miền Tây.',
                'experience'=>'Đi thuyền · Dạo vườn · Trải nghiệm homestay',
                'query'=>'Cù lao An Bình, Vĩnh Long, Việt Nam',
                'image'=>'assets/destinations/an-binh-canoe.png', 'alt'=>'Chèo xuồng trên dòng kênh dưới những hàng dừa nước', 'custom_image'=>true,
                'author'=>'Milei.vencel', 'license'=>'CC BY-SA 3.0', 'license_url'=>'https://creativecommons.org/licenses/by-sa/3.0/',
                'image_source'=>'https://commons.wikimedia.org/wiki/File:An_binh.JPG',
                'source'=>'https://vinhlongtourist.vn/vi/detailnews/?id=news_69048&t=gioi-thieu-san-pham-luu-tru-trai-nghiem-du-lich-an-binh',
                'number'=>'01', 'icon'=>'water',
            ],
            'van-thanh-mieu' => [
                'id'=>'van-thanh-mieu', 'name'=>'Văn Thánh Miếu', 'category'=>'Văn hóa & di sản',
                'area'=>'Phường Phước Hậu · Vĩnh Long', 'areas'=>['Phường Phước Hậu'],
                'intro'=>'Dừng chân trên đường Trần Phú để tìm hiểu một không gian văn hóa gắn với truyền thống hiếu học của Vĩnh Long. Những mái ngói và sân cây đưa hành trình về một nhịp trầm hơn.',
                'experience'=>'Tham quan kiến trúc · Tìm hiểu văn hóa',
                'query'=>'Văn Thánh Miếu Vĩnh Long, Trần Phú, Phước Hậu, Vĩnh Long, Việt Nam',
                'image'=>'assets/destinations/van-thanh-mieu.jpg', 'alt'=>'Văn Thánh Miếu Vĩnh Long, ảnh tư liệu năm 2011',
                'author'=>'Bùi Thụy Đào Nguyên', 'license'=>'CC BY-SA 3.0', 'license_url'=>'https://creativecommons.org/licenses/by-sa/3.0/',
                'image_source'=>'https://commons.wikimedia.org/wiki/File:Văn_Thánh_Miếu_Vĩnh_Long.jpg',
                'source'=>'https://vinhlongtourist.vn/vi/vanthanhmieuvinhlong',
                'number'=>'02', 'icon'=>'bank',
            ],
            'mang-thit' => [
                'id'=>'mang-thit', 'name'=>'Làng gạch gốm Mang Thít', 'category'=>'Làng nghề & trải nghiệm',
                'area'=>'Khu vực Mang Thít · Vĩnh Long', 'areas'=>['Mang Thít', 'Cái Nhum', 'Xã Cái Nhum', 'Nhơn Phú', 'Xã Nhơn Phú'],
                'intro'=>'Những mái lò gạch đỏ bên sông kể câu chuyện về một vùng làng nghề. Ghé khu vực kênh Thầy Cai, ngắm không gian gạch gốm và tìm hiểu dấu ấn lao động của người dân địa phương.',
                'experience'=>'Khám phá làng nghề · Ngắm cảnh ven sông',
                'query'=>'Lò gạch kênh Thầy Cai, Mang Thít, Vĩnh Long, Việt Nam',
                'image'=>'assets/destinations/mang-thit.jpg', 'alt'=>'Các lò gạch tại Mang Thít, Vĩnh Long, ảnh năm 2023',
                'author'=>'Tuong Lam Photos', 'license'=>'CC0 1.0', 'license_url'=>'https://creativecommons.org/publicdomain/zero/1.0/',
                'image_source'=>'https://commons.wikimedia.org/wiki/File:Lò_gạch_Mang_Thít_Vĩnh_Long.jpg',
                'source'=>'https://vinhlongtourist.vn/vi/detailnews/?id=news_69083&t=ket-noi-lang-nghe-gach-gom-mang-thit-voi-cac-diem-den-hinh-thanh-tuyen-trai-nghiem-dac-trung-vung-que-mang-thit',
                'number'=>'03', 'icon'=>'buildings',
            ],
            'lan-vuong' => [
                'id'=>'lan-vuong', 'name'=>'Khu du lịch Lan Vương', 'region'=>'Bến Tre', 'category'=>'Vui chơi & trải nghiệm',
                'area'=>'Khu vực Bến Tre', 'areas'=>['Khu vực Bến Tre cũ','Phường Bến Tre','Phường An Hội','Phú Nhuận'],
                'intro'=>'Khám phá không gian miệt vườn xanh tại Bến Tre, trải nghiệm các hoạt động vui chơi tập thể cùng gia đình và bạn bè.',
                'experience'=>'Trải nghiệm miệt vườn · Vui chơi tập thể', 'query'=>'Khu du lịch Lan Vương, Bến Tre, Việt Nam',
                'image'=>'assets/destinations/lan-vuong.png', 'alt'=>'Du khách tham gia trò chơi sông nước tại Khu du lịch Lan Vương', 'custom_image'=>true,
                'source'=>'https://bentretourism.vn/vi/dulichlanvuong', 'number'=>'04', 'icon'=>'tree',
            ],
            'ao-ba-om' => [
                'id'=>'ao-ba-om', 'name'=>'Ao Bà Om', 'region'=>'Trà Vinh', 'category'=>'Thiên nhiên & văn hóa Khmer',
                'area'=>'Khu vực Trà Vinh', 'areas'=>['Khu vực Trà Vinh cũ','Phường Trà Vinh','Phường Nguyệt Hóa','Phường Long Đức','Lương Hòa'],
                'intro'=>'Dạo quanh mặt ao yên ả dưới hàng sao, dầu cổ thụ với bộ rễ nổi độc đáo. Tận hưởng không gian xanh và tìm hiểu câu chuyện văn hóa Khmer ở Trà Vinh.',
                'experience'=>'Dạo quanh ao · Ngắm cây cổ thụ', 'query'=>'Ao Bà Om, Trà Vinh, Việt Nam',
                'image'=>'assets/destinations/ao-ba-om.png', 'alt'=>'Mặt nước Ao Bà Om với hoa sen và hàng cây dưới bầu trời hoàng hôn', 'custom_image'=>true,
                'source'=>'https://csdl.vietnamtourism.gov.vn/dest/?item=192', 'number'=>'05', 'icon'=>'water',
            ],
            'phat-ngoc-xa-loi' => [
                'id'=>'phat-ngoc-xa-loi', 'name'=>'Chùa Phật Ngọc Xá Lợi', 'region'=>'Vĩnh Long', 'category'=>'Kiến trúc & du lịch tâm linh',
                'area'=>'Khu vực Vĩnh Long', 'areas'=>['Phường Tân Ngãi','Tân Ngãi','Trường An'],
                'intro'=>'Dừng chân ngắm kiến trúc Phật giáo và tìm một khoảng lặng trong hành trình Vĩnh Long. Tham quan với trang phục lịch sự, giữ yên tĩnh và tôn trọng không gian tôn giáo.',
                'experience'=>'Tham quan kiến trúc · Vãn cảnh chùa', 'query'=>'Chùa Phật Ngọc Xá Lợi, Vĩnh Long, Việt Nam',
                'image'=>'assets/destinations/phat-ngoc-xa-loi.webp', 'alt'=>'Toàn cảnh bảo tháp và cổng Chùa Phật Ngọc Xá Lợi Vĩnh Long', 'custom_image'=>true,
                'source'=>'https://vinhlongtourist.vn/en/detailnews/?id=news_11665&t=chua-phat-ngoc-xa-loi-mot-diem-du-lich-tam-linh-thu-hut-du-khach', 'number'=>'06', 'icon'=>'bank',
            ],
        ];
        $sources = json_decode((string)file_get_contents(__DIR__ . '/../../database/destination_coordinates_sources.json'), true);
        $ids = array_keys($places);
        foreach (($sources ?? []) as $index => $source) {
            $profile = $source['result'] ?? [];
            $url = $profile['url'] ?? '';
            $label = $profile['title'] ?? '';
            if ($ids[$index] === 'mang-thit') {
                $url = $profile['links'][0] ?? '';
                $label = 'Lò Gạch Tám Thu';
            }
            if (preg_match('/!3d(-?[0-9.]+)!4d(-?[0-9.]+)/', $url, $match)) {
                $places[$ids[$index]]['lat'] = (float)$match[1];
                $places[$ids[$index]]['lon'] = (float)$match[2];
                $places[$ids[$index]]['coordinate_source'] = $url;
                $places[$ids[$index]]['distance_anchor'] = $label;
            }
        }
        return $places;
    }

    public static function find(string $id): ?array { return self::all()[$id] ?? null; }

    public static function searchPlaces(): array {
        return self::all() + [
            'dai-hoc-tra-vinh' => [
                'id' => 'dai-hoc-tra-vinh',
                'name' => 'Trường Đại học Trà Vinh (Khu I)',
                'aliases' => ['dai hoc tra vinh', 'dh tra vinh', 'dhtv', 'tvu', 'tra vinh university', '126 nguyen thien thanh'],
                'lat' => 9.9234516, 'lon' => 106.3465193,
                'distance_anchor' => 'Khu I, 126 Nguyễn Thiện Thành',
                'radius_km' => 5,
                'coordinate_source' => 'https://tanitour.vn/tra-vinh-university/',
                'source' => 'https://www.tvu.edu.vn/vinh-long-kham-pha-diem-du-lich-moi-toanh-mang-ten-dai-hoc-tra-vinh-khu-i/',
            ],
        ];
    }

    public static function findSearchPlace(string $id): ?array { return self::searchPlaces()[$id] ?? null; }

    public static function areaIds(array $place, array $areas): array {
        return array_values(array_map('intval', array_column(array_filter($areas,
            static fn(array $area): bool => in_array($area['ten'], $place['areas'], true)
        ), 'id')));
    }

    public static function searchFilters(array $place, array $areas): array {
        $filter = ['diem_den' => $place['id']];
        if (isset($place['lat'], $place['lon'])) {
            return $filter + ['near_lat' => $place['lat'], 'near_lon' => $place['lon'], 'radius_km' => $place['radius_km'] ?? 30];
        }
        return $filter + ['khu_vuc_ids' => self::areaIds($place, $areas)];
    }

    public static function mapUrl(array $place, bool $embed = false, bool $hotels = false): string {
        $query = ($hotels ? 'Khách sạn gần ' : '') . $place['query'];
        return $embed
            ? 'https://maps.google.com/maps?' . http_build_query(['q'=>$query, 'hl'=>'vi', 'z'=>13, 'output'=>'embed'])
            : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($query);
    }
}
