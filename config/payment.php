<?php

// Pengaturan pembayaran toko (file baru, terpisah dari config/shop.php).
return [
    // 'sandbox' = MODE SIMULASI untuk uji coba: kode VA / QR palsu dan ada tombol "simulasi bayar".
    // Untuk toko sungguhan, hubungkan ke penyedia pembayaran (Midtrans / Xendit / Tripay, dll).
    'driver' => env('PAYMENT_DRIVER', 'sandbox'),

    // Pembayaran yang belum dibayar akan kedaluwarsa (stok dikembalikan) setelah sekian jam
    'expire_hours' => 24,

    // Metode yang ditampilkan di halaman checkout. Kunci (qris, va_bca, ...) disimpan di payments.payment_method
    'groups' => [
        'qris' => [
            'label' => 'QRIS',
            'hint' => 'Scan satu kode dengan aplikasi bank atau e-wallet apa pun.',
            'type' => 'qris',
            'methods' => ['qris' => 'QRIS'],
        ],
        'va' => [
            'label' => 'Virtual Account',
            'hint' => 'Bayar lewat ATM, m-banking, atau internet banking.',
            'type' => 'va',
            'methods' => ['va_bca' => 'BCA', 'va_bni' => 'BNI', 'va_bri' => 'BRI', 'va_mandiri' => 'Mandiri'],
        ],
        'ewallet' => [
            'label' => 'E-Wallet',
            'hint' => 'Bayar langsung dari aplikasi dompet digitalmu.',
            'type' => 'ewallet',
            'methods' => ['ew_gopay' => 'GoPay', 'ew_ovo' => 'OVO', 'ew_dana' => 'DANA', 'ew_shopeepay' => 'ShopeePay'],
        ],
    ],

    // Awalan nomor VA untuk mode simulasi
    'sandbox_va_prefix' => ['va_bca' => '39', 'va_bni' => '8808', 'va_bri' => '26215', 'va_mandiri' => '8900'],
];
