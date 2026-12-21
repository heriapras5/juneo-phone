<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use DateTimeInterface;

class Tanggal
{
    public const BULAN_SINGKAT = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    public const BULAN_LENGKAP = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public static function bulanSingkat(int $bulan): string
    {
        return self::BULAN_SINGKAT[$bulan] ?? '';
    }

    public static function bulanLengkap(int $bulan): string
    {
        return self::BULAN_LENGKAP[$bulan] ?? '';
    }

    /**
     * Format tanggal dengan nama bulan Indonesia (M dan F).
     * Token format lain mengikuti aturan Carbon/PHP date().
     */
    public static function format(DateTimeInterface|string|null $date, string $format = 'd M Y'): string
    {
        if ($date === null || $date === '') {
            return '';
        }

        $carbon = $date instanceof CarbonInterface ? $date : Carbon::parse($date);
        $month = (int) $carbon->format('n');
        $result = '';
        $length = strlen($format);

        for ($i = 0; $i < $length; $i++) {
            $char = $format[$i];

            if ($char === '\\') {
                if ($i + 1 < $length) {
                    $result .= $format[++$i];
                }
                continue;
            }

            if ($char === 'M') {
                $result .= self::bulanSingkat($month);
                continue;
            }

            if ($char === 'F') {
                $result .= self::bulanLengkap($month);
                continue;
            }

            $result .= $carbon->format($char);
        }

        return $result;
    }
}
