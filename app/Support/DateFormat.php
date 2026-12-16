<?php

namespace App\Support;

use Carbon\CarbonInterface;

class DateFormat
{
    /**
     * @var array<int, string>
     */
    private const MONTHS_SHORT = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    /**
     * @var array<int, string>
     */
    private const MONTHS_LONG = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public static function short(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '';
        }

        return $date->format('d').' '.self::MONTHS_SHORT[(int) $date->format('n')].' '.$date->format('Y');
    }

    public static function long(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '';
        }

        return $date->format('j').' '.self::MONTHS_LONG[(int) $date->format('n')].' '.$date->format('Y');
    }
}
