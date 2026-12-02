<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/** Pembuat nomor resi otomatis yang dijamin belum dipakai pengiriman lain. */
class TrackingNumber
{
    /** Contoh: JNE261130482913 = awalan kurir + tanggal (yymmdd) + 6 angka acak. */
    public static function generate(?string $courier = null): string
    {
        $prefix = self::prefix($courier);

        do {
            $number = $prefix.now()->format('ymd').str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (DB::table('shipments')->where('tracking_number', $number)->exists());

        return $number;
    }

    private static function prefix(?string $courier): string
    {
        $c = mb_strtolower((string) $courier);
        foreach (['jne' => 'JNE', 'j&t' => 'JNT', 'jnt' => 'JNT', 'sicepat' => 'SCP', 'pos' => 'POS', 'anteraja' => 'ANT', 'tiki' => 'TKI'] as $key => $code) {
            if (str_contains($c, $key)) {
                return $code;
            }
        }

        $p = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', (string) $courier), 0, 3));

        return $p !== '' ? $p : 'KK';
    }
}
