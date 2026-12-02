<?php

namespace App\Support;

class Fmt
{
    public static function rp($v): string
    {
        return 'Rp ' . number_format((int) $v, 0, ',', '.');
    }

    /** 12450000 => "Rp 12,45M", 2500000000 => "Rp 2,5B", 100403 => "Rp 100.403" */
    public static function rpShort($value): string
    {
        $v = (int) $value;
        foreach ([1_000_000_000 => 'B', 1_000_000 => 'M'] as $divisor => $suffix) {
            if ($v >= $divisor) {
                $n = number_format(round($v / $divisor, 2), 2, ',', '.');
                return 'Rp ' . rtrim(rtrim($n, '0'), ',') . $suffix;
            }
        }
        return 'Rp ' . number_format($v, 0, ',', '.');
    }

    /** "images/x.png" => public/images, selain itu => storage publik (php artisan storage:link). */
    public static function img(?string $path): ?string
    {
        if (! $path) return null;
        $path = ltrim($path, '/');

        return str_starts_with($path, 'images/') ? asset($path) : asset('storage/' . $path);
    }

    /** Perbandingan bulan ini dan bulan lalu => [teks, kelas css]. */
    public static function trend($now, $prev): array
    {
        if ($prev == 0) {
            return $now > 0 ? ['↑ baru', 'up'] : ['→ 0%', ''];
        }
        $pct = (int) round(($now - $prev) / $prev * 100);
        if ($pct > 0) return ['↑ ' . $pct . '%', 'up'];
        if ($pct < 0) return ['↓ ' . abs($pct) . '%', 'dn'];
        return ['→ 0%', ''];
    }
}
