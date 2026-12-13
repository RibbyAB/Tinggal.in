<?php

namespace App\Support;

class Money
{
    public static function format(mixed $amount): string
    {
        return 'Rp ' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }

    /** Format ringkas untuk kartu dashboard: Rp 6,9 jt / Rp 1,2 m / Rp 850 rb. */
    public static function compact(mixed $amount): string
    {
        $n = (float) ($amount ?? 0);

        if ($n >= 1_000_000_000) {
            return 'Rp ' . rtrim(rtrim(number_format($n / 1_000_000_000, 1, ',', '.'), '0'), ',') . ' M';
        }
        if ($n >= 1_000_000) {
            return 'Rp ' . rtrim(rtrim(number_format($n / 1_000_000, 1, ',', '.'), '0'), ',') . ' jt';
        }
        if ($n >= 1_000) {
            return 'Rp ' . number_format($n / 1_000, 0, ',', '.') . ' rb';
        }

        return 'Rp ' . number_format($n, 0, ',', '.');
    }
}
