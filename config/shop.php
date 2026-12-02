<?php

// Pengaturan toko. Ubah nilai di sini, tidak perlu menyentuh controller / tampilan.
return [
    'name' => 'Kait & Khad',

    // Nomor WhatsApp toko, format internasional 
    'whatsapp' => '6281234567890',

    // Ongkir sederhana: tarif flat, gratis kalau belanja mencapai batas tertentu.
    'shipping_flat' => 15000,
    'free_shipping_min' => 250000,

    // Maksimal jumlah per produk dalam satu pesanan
    'max_qty' => 10,

    // Rekening untuk transfer manual (GANTI dengan rekening toko yang asli)
    'bank' => [
        'name' => 'BCA',
        'number' => '1234567890',
        'holder' => 'Kait & Khad',
    ],
];
