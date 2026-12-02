<?php

namespace App\Services;

/**
 * Hanya penyangga kompatibilitas: dulu keranjang disimpan di session, sekarang di database (UserCart).
 * Dibiarkan supaya AppServiceProvider versi lama yang masih menyebut SessionCart tidak error.
 * Aman dihapus setelah AppServiceProvider dikembalikan ke versi aslimu.
 */
class SessionCart extends UserCart
{
}
