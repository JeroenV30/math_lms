<?php

namespace App\Services;

final class ContrastColor
{
    private static function mix(string $from, string $to, float $fraction): string
    {
        $hex = '#';
        foreach ([1, 3, 5] as $i) {
            $a = hexdec(substr($from, $i, 2));
            $b = hexdec(substr($to, $i, 2));
            $hex .= sprintf('%02x', round($a + ($b - $a) * $fraction));
        }

        return $hex;
    }

    private static function luminance(string $color): float
    {
        $sum = 0;
        foreach ([1 => .2126, 3 => .7152, 5 => .0722] as $i => $weight) {
            $c = hexdec(substr($color, $i, 2)) / 255;
            $sum += $weight * ($c <= .04045 ? $c / 12.92 : (($c + .055) / 1.055) ** 2.4);
        }

        return $sum;
    }

    public static function contrast(string $a, string $b): float
    {
        $x = self::luminance($a);
        $y = self::luminance($b);

        return (max($x, $y) + .05) / (min($x, $y) + .05);
    }

    public static function readable(string $color, string $background, float $ratio = 4.5): string
    {
        $end = self::luminance($background) > .179 ? '#000000' : '#ffffff';
        for ($step = 0; $step < 100; $step += 2) {
            $candidate = self::mix($color, $end, $step / 100);
            if (self::contrast($candidate, $background) >= $ratio) {
                return $step ? $candidate : $color;
            }
        }

        return $end;
    }

    public static function variables(string $color): string
    {
        static $cache = [];

        return $cache[$color] ??= '--domain-light:'.self::readable($color, self::mix('#eaf1ec', $color, 31 / 255), 4.7)
            .';--domain-dark:'.self::readable($color, self::mix('#17302a', $color, 31 / 255), 4.7);
    }
}
