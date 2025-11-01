<?php
namespace App\Enums;

enum ChargeDetails: string
{
    case SHA = 'SHA';
    case OUR = 'OUR';
    case OTHER = 'OTHER';

    public static function fromValue(?string $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return match($value) {
            'SHA' => self::SHA,
            'OUR' => self::OUR,
            'OTHER' => self::OTHER,
            default => null,
        };
    }
}
