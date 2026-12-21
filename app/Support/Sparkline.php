<?php

namespace App\Support;

/**
 * Generator path SVG untuk sparkline KPI dashboard.
 *
 * Satu path kontinu dipakai oleh semua layer (garis, glow, fill, flow, dot)
 * sehingga secara geometri mustahil terlihat "terputus".
 */
class Sparkline
{
    public const WIDTH = 200.0;
    public const HEIGHT = 40.0;
    public const PAD_TOP = 8.0;
    public const PAD_BOTTOM = 34.0;
    public const END_Y = 5.0;
    public const TAIL_START = 0.86;

    /**
     * Bangun path sparkline dari deret nilai.
     *
     * @param  array<int, int|float|string|null>  $values
     * @return array{d: string, endX: float, endY: float}
     */
    public static function path(array $values, string $seed = 'spark'): array
    {
        $values = array_values(array_map(
            fn ($v) => is_numeric($v) ? (float) $v : 0.0,
            $values
        ));

        $points = self::isFlat($values)
            ? self::wavePoints($seed)
            : self::dataPoints($values);

        $d = self::smooth($points);

        return [
            'd' => $d,
            'endX' => round($points[count($points) - 1][0], 2),
            'endY' => round($points[count($points) - 1][1], 2),
        ];
    }

    protected static function isFlat(array $values): bool
    {
        if (count($values) < 3) {
            return true;
        }

        $min = min($values);
        $max = max($values);

        // Semua nol / semua sama -> tidak ada bentuk sama sekali.
        return abs($max - $min) < 0.0001;
    }

    /**
     * Titik dari data asli, diakhiri ekor yang selalu naik ke atas.
     *
     * @return array<int, array{0: float, 1: float}>
     */
    protected static function dataPoints(array $values): array
    {
        $values = self::downsample($values, 22);

        $min = min($values);
        $max = max($values);
        $range = $max - $min;
        if ($range <= 0) {
            $range = 1;
        }

        $bodyEnd = self::WIDTH * self::TAIL_START;
        $count = count($values);
        $span = self::PAD_BOTTOM - self::PAD_TOP;

        $points = [];
        foreach ($values as $i => $value) {
            $x = $count > 1 ? ($i / ($count - 1)) * $bodyEnd : 0.0;
            $ratio = ($value - $min) / $range;
            $y = self::PAD_BOTTOM - ($ratio * $span);

            $points[] = [$x, self::clampY($y)];
        }

        // Ekor naik: titik akhir dipaksa ke atas agar ujung garis selalu menanjak.
        $points[] = [self::WIDTH - 5, self::END_Y];

        return $points;
    }

    /**
     * Gelombang lembut deterministik saat data tidak cukup / datar.
     *
     * @return array<int, array{0: float, 1: float}>
     */
    protected static function wavePoints(string $seed): array
    {
        $count = 18;
        $hash = crc32($seed);
        $phase = ($hash % 360) * M_PI / 180;
        $amplitude = 6.0 + ($hash % 5);
        $mid = (self::PAD_TOP + self::PAD_BOTTOM) / 2;
        $bodyEnd = self::WIDTH * self::TAIL_START;

        $points = [];
        for ($i = 0; $i < $count; $i++) {
            $t = $i / ($count - 1);
            $x = $t * $bodyEnd;
            $y = $mid
                + sin(($t * 2.2 * M_PI) + $phase) * $amplitude * (1 - ($t * 0.35))
                + cos(($t * 4.1 * M_PI) + $phase * 0.6) * 1.6;

            $points[] = [$x, self::clampY($y)];
        }

        $points[] = [self::WIDTH - 5, self::END_Y];

        return $points;
    }

    /**
     * Catmull-Rom -> cubic Bezier. Menghasilkan kurva halus tanpa sudut tajam.
     *
     * @param  array<int, array{0: float, 1: float}>  $points
     */
    protected static function smooth(array $points): string
    {
        $n = count($points);
        if ($n === 0) {
            return '';
        }
        if ($n === 1) {
            return sprintf('M%s,%s', round($points[0][0], 2), round($points[0][1], 2));
        }

        $d = sprintf('M%s,%s', self::num($points[0][0]), self::num($points[0][1]));

        for ($i = 0; $i < $n - 1; $i++) {
            $p0 = $points[$i - 1] ?? $points[$i];
            $p1 = $points[$i];
            $p2 = $points[$i + 1];
            $p3 = $points[$i + 2] ?? $p2;

            $c1x = $p1[0] + ($p2[0] - $p0[0]) / 6;
            $c1y = $p1[1] + ($p2[1] - $p0[1]) / 6;
            $c2x = $p2[0] - ($p3[0] - $p1[0]) / 6;
            $c2y = $p2[1] - ($p3[1] - $p1[1]) / 6;

            $d .= sprintf(
                ' C%s,%s %s,%s %s,%s',
                self::num($c1x),
                self::num(self::clampY($c1y)),
                self::num($c2x),
                self::num(self::clampY($c2y)),
                self::num($p2[0]),
                self::num($p2[1])
            );
        }

        return $d;
    }

    /**
     * Kurangi jumlah sampel agar path tidak terlalu panjang saat data banyak.
     *
     * @param  array<int, float>  $values
     * @return array<int, float>
     */
    protected static function downsample(array $values, int $max): array
    {
        $count = count($values);
        if ($count <= $max) {
            return $values;
        }

        $result = [];
        for ($i = 0; $i < $max; $i++) {
            $index = (int) round(($i / ($max - 1)) * ($count - 1));
            $result[] = $values[$index];
        }

        return $result;
    }

    protected static function clampY(float $y): float
    {
        return max(2.0, min(self::HEIGHT - 2, $y));
    }

    protected static function num(float $value): string
    {
        $rounded = round($value, 2);

        return rtrim(rtrim(number_format($rounded, 2, '.', ''), '0'), '.');
    }
}
