<?php

namespace App\Support;

use Illuminate\Support\Number;

final class Rupiah
{
    /**
     * Format an amount as a full rupiah string, e.g. "Rp 1.130.000.000".
     */
    public static function format(int|float $amount): string
    {
        return 'Rp '.Number::format($amount, locale: 'id');
    }

    /**
     * Format an amount using the shortest readable unit, e.g. "Rp 1,68 M".
     */
    public static function short(int|float $amount): string
    {
        $units = [
            1_000_000_000 => 'M',
            1_000_000 => 'jt',
            1_000 => 'rb',
        ];

        foreach ($units as $divisor => $suffix) {
            if ($amount >= $divisor) {
                return 'Rp '.Number::format($amount / $divisor, 0, 2, locale: 'id').' '.$suffix;
            }
        }

        return 'Rp '.Number::format($amount, locale: 'id');
    }
}
