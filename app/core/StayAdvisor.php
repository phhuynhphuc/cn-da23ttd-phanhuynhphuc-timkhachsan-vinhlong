<?php
declare(strict_types=1);

class StayAdvisor
{
    public const WELCOME = 'Bạn muốn ở khu vực nào và ngân sách khoảng bao nhiêu mỗi đêm? Mình cũng có thể gợi ý nơi ở gần điểm tham quan hoặc tra cứu thông tin liên hệ.';

    private const AMENITY_ALIASES = [
        'wifi mien phi' => ['wifi', 'wi fi'],
        'bai do xe' => ['cho do xe', 'bai dau xe', 'cho dau xe'],
        'ho boi' => ['be boi'],
        'bua sang' => ['an sang', 'bao gom an sang'],
        'dieu hoa' => ['may lanh'],
        'view song' => ['nhin ra song', 'huong song'],
        'cho phep thu cung' => ['thu cung', 'pet friendly'],
    ];

    public function __construct(private KhachSanModel $hotels)
    {
    }

    public function lookupQuestion(string $original, string $rewritten): string
    {
        $target = $this->nearbyTarget(self::fold($original));
        return $target !== null && !$this->isRelativeTarget($target) ? $original : $rewritten;
    }

    public function reply(string $message, array &$filters, ?int $hotelId = null): array
    {
        $text = self::fold($message);
        if ($text === '' || in_array($text, ['chao', 'xin chao', 'hello', 'hi', 'cam on'], true)) {
            return ['message' => self::WELCOME];
        }
        if (self::contains($text, ['quen mat khau', 'lay lai mat khau'])) {
            return [
                'message' => 'Mở trang Quên mật khẩu và chọn email đã đăng ký hoặc số điện thoại đã xác minh để yêu cầu mã.',
                'links' => [$this->link('Quên mật khẩu', 'forgot_password')],
            ];
        }
        if (self::contains($text, ['huy dat phong', 'kiem tra yeu cau', 'trang thai dat phong', 'lich su dat phong', 'phong cua toi'])) {
            return $this->bookingHelp($hotelId);
        }
        $nearby = $this->nearbyTarget($text);
        $relative = $nearby !== null && $this->isRelativeTarget($nearby);
        if (self::contains($text, ['dat phong', 'giu phong', 'con phong', 'het phong', 'phong trong'])
            && $nearby === null
            && !self::contains($text, ['tim khach san', 'tim homestay', 'tim cho nghi', 'tim noi luu tru', 'goi y'])) {
            return $this->bookingHelp($hotelId);
        }

        $budget = $this->budget($message, $text);
        if ($hotelId !== null && !$budget && ($nearby === null || $relative)
            && self::contains($text, ['gia bao nhieu', 'gia phong', 'dia chi', 'chi duong', 'tuong tu', 'gan day', 'quanh day', 'tien ich', 'lien he', 'chi tiet khach san'])) {
            $hotel = $this->publishedHotel($hotelId);
            if ($hotel) {
                if (self::contains($text, ['tuong tu', 'gan day', 'quanh day'])) {
                    $matches = self::contains($text, ['tuong tu']) ? $this->hotels->goiY($hotel) : $this->hotels->ganDay($hotel);
                    return [
                        'message' => $matches ? 'Các nơi lưu trú bạn có thể tham khảo thêm.' : 'Hiện chưa có gợi ý phù hợp với cơ sở này.',
                        'hotels' => array_map([$this, 'card'], $matches),
                    ];
                }
                $card = $this->card($hotel);
                if (self::contains($text, ['tien ich', 'chi tiet khach san'])) {
                    $amenities = array_column($this->hotels->tienIch($hotelId), 'ten');
                    $answer = $amenities
                        ? $hotel['ten'] . ' có những tiện ích đã xác minh gồm ' . implode(', ', $amenities) . '.'
                        : 'Website chưa có tiện ích đã xác minh cho ' . $hotel['ten'] . '.';
                } elseif (self::contains($text, ['dia chi', 'chi duong', 'lien he'])) {
                    $answer = $hotel['ten'] . ' ở ' . $hotel['dia_chi'] . '.';
                    if (!empty($hotel['dien_thoai'])) $answer .= ' Số liên hệ công khai ' . $hotel['dien_thoai'] . '.';
                } else {
                    $answer = $card['price'] ? $hotel['ten'] . ' có giá tham khảo ' . $card['price'] . '.'
                        : 'Website chưa có giá đã xác minh cho ' . $hotel['ten'] . '.';
                }
                return ['message' => $answer, 'links' => [$this->link('Xem chi tiết', 'hotel', ['id' => (int)$hotel['id']])]];
            }
        }

        $areas = $this->hotels->danhSachKhuVuc();
        if ($nearby !== null) {
            $place = $relative
                ? DestinationCatalog::findSearchPlace($filters['diem_den'] ?? '')
                : $this->matchingPlace($nearby, true);
            if (!isset($place['lat'], $place['lon'])) {
                return ['message' => 'Mình chưa xác định được tọa độ của mốc bạn hỏi. Bạn thử ghi tên đầy đủ hoặc chọn một mốc đã có trên website, ví dụ “Đại học Trà Vinh (Khu I)” hay “Ao Bà Om”.'];
            }
            $location = ['diem_den' => $place['id']];
        } else {
            $location = $this->location($text, $areas);
        }
        $new = $location;
        $types = $this->hotels->danhSachLoaiHinh();
        $type = $this->matchingRow($text, array_values(array_filter($types, static fn(array $row): bool => $row['ten'] !== 'Khách sạn')))
            ?? $this->matchingRow($text, $types);
        if ($type) $new['loai_hinh'] = (int)$type['id'];

        $amenities = $this->hotels->danhSachTienIchAdmin();
        foreach ($amenities as $amenity) {
            $name = self::fold($amenity['ten']);
            if (self::contains($text, [$name, ...(self::AMENITY_ALIASES[$name] ?? [])])) {
                $new['tien_ich'][] = (int)$amenity['id'];
            }
        }
        if ($budget) {
            $new += $budget;
        } elseif (self::contains($text, ['ngan sach', 'tam gia', 'duoi', 'toi da', 'tro xuong', 'tro len'])
            && preg_match('/\d/u', $text)) {
            return ['message' => 'Bạn ghi rõ đơn vị giúp mình, ví dụ “dưới 500k/đêm” hoặc “từ 500.000 đến 1 triệu”.'];
        }

        $generic = self::contains($text, ['goi y', 'tim khach san', 'tim cho nghi', 'tim noi o', 'tim noi luu tru', 'gia re']);
        $keyword = preg_replace('/^(?:cho mình|cho tôi|tìm giúp mình|tìm giúp tôi|tìm|tên)\s+/iu', '', $message);
        $keyword = trim((string)$keyword, " \t\n\r?.!");
        $mayNameHotel = $nearby === null && $type && self::fold($type['ten']) !== self::fold($keyword) && !$budget && empty($new['tien_ich'])
            && !self::contains($text, ['o', 'tai', 'gan', 'co', 'goi y', 'tu van', 'dep', 'tot', 'nhat', 'gia re']);
        if ((!$new && !$generic) || $mayNameHotel) {
            if ($keyword !== '' && mb_strlen($keyword, 'UTF-8') <= 60) {
                $named = $this->hotels->danhSach(['q' => $keyword, 'sort' => 'google'], 1, 4);
                if ($mayNameHotel) {
                    $named = array_values(array_filter($named,
                        static fn(array $hotel): bool => str_contains(self::fold($hotel['ten']), self::fold($keyword))
                    ));
                }
                if ($named || $mayNameHotel) {
                    $filters = ['q' => $keyword];
                    return $this->results($named, $filters + ['sort' => 'google'], ['Từ khóa ' . $keyword]);
                }
            }
        }
        if (!$new && !$generic) {
            return [
                'message' => 'Bạn cho mình thêm khu vực hoặc tên nơi lưu trú nhé. Ví dụ “homestay gần Cù lao An Bình” hoặc “khách sạn ở Bến Tre có hồ bơi”.',
                'links' => [$this->link('Tìm nơi lưu trú', 'search')],
            ];
        }

        if ($location) unset($filters['diem_den'], $filters['tinh'], $filters['khu_vuc'], $filters['q']);
        if ($budget) unset($filters['gia_min'], $filters['gia_max']);
        $filters = array_replace($filters, $new);
        $query = $filters;
        if (!empty($filters['diem_den'])) {
            $place ??= DestinationCatalog::findSearchPlace($filters['diem_den']);
            if ($place) $query += DestinationCatalog::searchFilters($place, $areas);
        }
        $query['sort'] = isset($query['near_lat']) ? 'distance' : 'google';
        $summary = $this->summary($filters, $areas, $types, $amenities, $place ?? null);
        return $this->results($this->hotels->danhSach($query, 1, 4), $filters + ['sort' => $query['sort']], $summary, $query['radius_km'] ?? null);
    }

    private function location(string $text, array $areas): array
    {
        $place = $this->matchingPlace($text, false);
        if ($place) return ['diem_den' => $place['id']];
        $area = $this->matchingRow($text, $areas);
        if ($area) return ['khu_vuc' => (int)$area['id']];
        $province = $this->matchingRow($text, $this->hotels->danhSachTinh());
        return $province ? ['tinh' => (int)$province['id']] : [];
    }

    private function nearbyTarget(string $text): ?string
    {
        if (!preg_match('/(?:\A| )(?:gan|quanh|sat|ke ben) (.+)\z/', $text, $match)
            || preg_match('/\A(?:khoang )?\d+(?: \d+)? *(?:k|tr|trieu|nghin|ngan|dong|vnd|d|moi dem)(?: |\z)/', $match[1])) {
            return null;
        }
        return $match[1];
    }

    private function isRelativeTarget(string $target): bool
    {
        return preg_match('/\A(?:day|do|noi nay|noi do|khu nay|khu do|nhat)(?: |\z)/', $target) === 1;
    }

    private function matchingPlace(string $text, bool $nearby): ?array
    {
        foreach (DestinationCatalog::searchPlaces() as $place) {
            $names = [self::fold($place['name']), ...($place['aliases'] ?? [])];
            if ($nearby || $place['id'] !== 'mang-thit') {
                $names[] = str_replace('-', ' ', $place['id']);
            }
            $candidate = $text;
            if ($place['id'] === 'dai-hoc-tra-vinh') {
                if (preg_match('/\b(?:khu|co so|campus) (\d+|i{1,3}|iv|v|mot|hai|ba|bon|nam)\b/', $text, $campus)
                    && !in_array($campus[1], ['1', 'i', 'mot'], true)) {
                    continue;
                }
                $candidate = preg_replace('/\A(?:khu|co so|campus) (?:1|i|mot) /', '', $text);
                $names = [...$names, 'truong dai hoc tra vinh', 'truong dh tra vinh', 'truong dhtv'];
            }
            foreach ($names as $name) {
                if ($nearby ? str_starts_with($candidate . ' ', $name . ' ') : self::contains($candidate, [$name])) {
                    return $place;
                }
            }
        }
        return null;
    }

    private function matchingRow(string $text, array $rows): ?array
    {
        $best = null;
        $length = 0;
        foreach ($rows as $row) {
            $name = self::fold($row['ten']);
            if (strlen($name) > $length && self::contains($text, [$name])) {
                $best = $row;
                $length = strlen($name);
            }
        }
        return $best;
    }

    private function budget(string $message, string $text): array
    {
        $message = preg_replace('/\b(\d+)\s*tr\s*([0-9]{1,2})(?![\pL\d])/iu', '$1,$2 triệu', $message);
        preg_match_all('/(?<![\pL\d.,])(\d{1,3}(?:[.,]\d{3})+|\d+(?:[.,]\d+)?)\h*(triệu|trieu|nghìn|nghin|ngàn|ngan|đồng|dong|vnđ|vnd|tr|k|đ|d)?(?![\pL\d.,])/iu',
            $message, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        $previous = null;
        foreach ($matches as $match) {
            $unit = self::fold($match[2][0] ?? '');
            $amount = $this->money($match[1][0], $unit);
            if ($amount && $previous !== null) {
                $end = $previous[0][1] + strlen($previous[0][0]);
                $between = trim(substr($message, $end, $match[0][1] - $end));
                if (preg_match('/\A(?:[-–—]|đến|den|tới|toi)\z/iu', $between)) {
                    $firstUnit = self::fold($previous[2][0] ?? '');
                    $first = $this->money($previous[1][0], $firstUnit) ?? $this->money($previous[1][0], $unit);
                    if ($first) return ['gia_min' => min($first, $amount), 'gia_max' => max($first, $amount)];
                }
            }
            $previous = $match;
        }
        foreach ($matches as $match) {
            $amount = $this->money($match[1][0], self::fold($match[2][0] ?? ''));
            if ($amount) {
                $minimum = self::contains($text, ['tren', 'it nhat', 'tro len', 'toi thieu'])
                    || (self::contains($text, ['tu']) && !self::contains($text, ['duoi', 'toi da', 'tro xuong']));
                return [$minimum ? 'gia_min' : 'gia_max' => $amount];
            }
        }
        return [];
    }

    private function money(string $number, string $unit): ?int
    {
        $grouped = preg_match('/\A\d{1,3}(?:[.,]\d{3})+\z/', $number);
        $amount = (float)($grouped ? str_replace([',', '.'], '', $number) : str_replace(',', '.', $number));
        $amount *= match ($unit) {
            'tr', 'trieu' => 1000000,
            'k', 'nghin', 'ngan' => 1000,
            default => 1,
        };
        return $amount >= 10000 && $amount <= 100000000 ? (int)round($amount) : null;
    }

    private function summary(array $filters, array $areas, array $types, array $amenities, ?array $place): array
    {
        $areaNames = array_column($areas, 'ten', 'id');
        $provinceNames = isset($filters['tinh']) ? array_column($this->hotels->danhSachTinh(), 'ten', 'id') : [];
        $typeNames = array_column($types, 'ten', 'id');
        $amenityNames = array_column($amenities, 'ten', 'id');
        $summary = [
            $place ? 'Gần ' . $place['name'] : ($areaNames[$filters['khu_vuc'] ?? 0] ?? $provinceNames[$filters['tinh'] ?? 0] ?? ''),
            $typeNames[$filters['loai_hinh'] ?? 0] ?? '',
            isset($filters['gia_min']) ? 'Từ ' . vnd($filters['gia_min']) . '/đêm' : '',
            isset($filters['gia_max']) ? 'Tối đa ' . vnd($filters['gia_max']) . '/đêm' : '',
            $filters['q'] ?? '',
        ];
        foreach ($filters['tien_ich'] ?? [] as $id) $summary[] = $amenityNames[$id] ?? '';
        return array_filter($summary);
    }

    private function results(array $hotels, array $filters, array $summary, ?int $radius = null): array
    {
        $criteria = $summary ? ' (' . implode(' · ', $summary) . ')' : '';
        return [
            'message' => $hotels
                ? ($radius === null
                    ? 'Mình tìm được vài nơi lưu trú phù hợp' . $criteria . '.'
                    : 'Các nơi lưu trú phù hợp được xếp từ gần đến xa trong bán kính ' . $radius . ' km theo đường chim bay' . $criteria . '.')
                : 'Chưa có kết quả phù hợp' . $criteria . ' trong dữ liệu đã xác minh. Bạn có thể chỉnh bộ lọc hoặc chọn Tìm mới.',
            'hotels' => array_map([$this, 'card'], $hotels),
            'links' => [$this->link($hotels ? 'Xem danh sách đầy đủ' : 'Chỉnh bộ lọc tìm kiếm', 'search', $filters)],
        ];
    }

    private function bookingHelp(?int $hotelId): array
    {
        $hotel = $hotelId !== null ? $this->publishedHotel($hotelId) : null;
        $link = $hotel
            ? ['label' => 'Xem thông tin liên hệ', 'url' => app_url('/index.php?page=hotel&id=' . (int)$hotel['id'])]
            : $this->link('Tìm nơi lưu trú', 'search');
        return [
            'message' => 'VinhLongStay hỗ trợ tìm kiếm và gợi ý nơi lưu trú. Bạn liên hệ trực tiếp cơ sở qua thông tin trên trang chi tiết để hỏi phòng và đặt chỗ.',
            'links' => [$link],
        ];
    }

    private function publishedHotel(int $id): ?array
    {
        $hotel = $this->hotels->timTheoId($id);
        return !empty($hotel['hien_thi']) && ($hotel['thong_tin_trang_thai'] ?? '') === 'da_xac_minh' ? $hotel : null;
    }

    private function card(array $hotel): array
    {
        return [
            'id' => (int)$hotel['id'],
            'name' => $hotel['ten'],
            'area' => $hotel['ten_khu_vuc'] ?? '',
            'price' => ($hotel['gia_trang_thai'] ?? '') === 'da_xac_minh' && (int)$hotel['gia_tu'] > 0
                ? vnd((int)$hotel['gia_tu']) . '/đêm' : null,
            'rating' => google_rating_is_verified($hotel) ? (float)$hotel['google_rating'] : null,
            'distance' => isset($hotel['distance_km']) ? round((float)$hotel['distance_km'], 1) : null,
            'url' => app_url('/index.php?page=hotel&id=' . (int)$hotel['id']),
        ];
    }

    private function link(string $label, string $page, array $query = []): array
    {
        return ['label' => $label, 'url' => app_url('/index.php?' . http_build_query(['page' => $page] + $query))];
    }

    private static function fold(string $text): string
    {
        return str_replace('-', ' ', make_slug($text));
    }

    private static function contains(string $text, array $phrases): bool
    {
        foreach ($phrases as $phrase) {
            if ($phrase !== '' && str_contains(' ' . $text . ' ', ' ' . $phrase . ' ')) return true;
        }
        return false;
    }
}
