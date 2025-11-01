<?php
namespace App\Enums;

enum PaymentType: string
{
    case STANDARD = '99';
    case URGENT = '421';
    case INTERNATIONAL = '422';
    case OTHER = '111';

    public static function fromValue(?string $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return match($value) {
            '99' => self::STANDARD,
            '421' => self::URGENT,
            '422' => self::INTERNATIONAL,
            '111' => self::OTHER,
            default => null,
        };
    }
}
