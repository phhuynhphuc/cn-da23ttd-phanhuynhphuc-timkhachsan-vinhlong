<?php
declare(strict_types=1);

final class PublicationValidator
{
    public static function errors(array $data): array
    {
        $errors = [];
        foreach (['ten' => 'tên', 'dia_chi' => 'địa chỉ'] as $field => $label) {
            if (trim((string)($data[$field] ?? '')) === '') $errors[] = $label;
        }
        foreach (['khu_vuc_id' => 'khu vực', 'loai_hinh_id' => 'loại hình'] as $field => $label) {
            if ((int)($data[$field] ?? 0) <= 0) $errors[] = $label;
        }
        return $errors;
    }
}
