<?php
declare(strict_types=1);

final class RecommendationScoring
{
    public static function score(int $areaId, int $typeId, int $price, int $candidateAreaId, int $candidateTypeId, int $candidatePrice, int $priceThreshold): int
    {
        return ($areaId === $candidateAreaId ? 3 : 0)
            + ($typeId === $candidateTypeId ? 2 : 0)
            + self::priceBonus($price, $candidatePrice, $priceThreshold);
    }

    public static function priceBonus(int $price, int $candidatePrice, int $threshold): int
    {
        return $price > 0 && $candidatePrice > 0 && abs($price - $candidatePrice) < $threshold ? 1 : 0;
    }

    public static function historyStats(array $history): array
    {
        $viewedIds = array_unique(array_map('intval', array_column($history, 'id')));
        $areaIds = array_unique(array_map('intval', array_column($history, 'khu_vuc_id')));
        $typeIds = array_unique(array_map('intval', array_column($history, 'loai_hinh_id')));
        $prices = array_filter(array_map('intval', array_column($history, 'gia_tu')), static fn(int $price): bool => $price > 0);

        return [
            'viewedIds' => $viewedIds,
            'areaIds' => $areaIds,
            'typeIds' => $typeIds,
            'avgPrice' => $prices ? (int)(array_sum($prices) / count($prices)) : null,
        ];
    }
}
