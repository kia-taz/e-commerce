<?php

// Aturan refund toko.
return [
    // Batas waktu refund sejak pembayaran berhasil (jam)
    'window_hours' => 24,

    // 'or'  = refund bisa kalau barang BELUM dikirim ATAU masih dalam batas waktu setelah bayar
    // 'and' = refund hanya bisa kalau barang belum dikirim DAN masih dalam batas waktu
    'rule' => 'or',

    // Pilihan alasan di form pelanggan
    'reasons' => [
        'Salah memesan / berubah pikiran',
        'Ingin ganti warna atau ukuran',
        'Pesanan dobel',
        'Menemukan harga lebih murah',
        'Lainnya',
    ],
];
