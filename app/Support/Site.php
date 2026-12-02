<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Konten beranda toko yang bisa diubah dari admin (menu Edit Toko).
 * Nilai disimpan di tabel `settings` dengan awalan "site_". Kosong = pakai teks bawaan di bawah.
 */
class Site
{
    public const DEFAULTS = [
        'announce_on' => '1',
        'announce_link_on' => '1',
        'announce_link_text' => 'Baru belajar crochet? Mulai dari Starter Kit',
        'announce_link_url' => '/produk?kategori=perlengkapan',
        'hero_badge' => 'Toko crochet kecil, penuh cinta',
        'hero_title_start' => 'Crochet itu mudah, mulai dari',
        'hero_title_hl' => 'simpul pertama',
        'hero_title_end' => '.',
        'hero_sub' => 'Alat, benang, dan karya rajut handmade. Baru belajar atau sudah mahir, semua ada di sini dan gampang dipesan.',
        'hero_btn1_text' => 'Belanja sekarang',
        'hero_btn1_url' => '/produk',
        'hero_btn2_on' => '1',
        'hero_btn2_text' => 'Aku pemula',
        'hero_btn2_url' => '/produk?kategori=perlengkapan',
        'paths_title' => 'Hari ini mau ngapain?',
        'paths_sub' => 'Pilih yang paling cocok, nanti kami antar ke produk yang tepat.',
        'path1_title' => 'Mau belajar crochet',
        'path1_desc' => 'Paket pemula lengkap, tinggal mulai.',
        'path1_cta' => 'Lihat Starter Kit →',
        'path1_url' => '/produk/starter-kit-crochet-pemula',
        'path2_title' => 'Mau beli alat & benang',
        'path2_desc' => 'Hakpen, benang katun, wol, dan bahan lain.',
        'path2_cta' => 'Lihat alat & bahan →',
        'path2_url' => '/produk?kategori=bahan-alat',
        'path3_title' => 'Mau yang sudah jadi',
        'path3_desc' => 'Cardigan, boneka, tas, dan hadiah mungil.',
        'path3_cta' => 'Lihat karya jadi →',
        'path3_url' => '/produk?kategori=karya-jadi',
        'cats_title' => 'Belanja per kategori',
        'featured_title' => 'Pilihan favorit',
        'featured_sub' => 'Yang paling sering dicari pelanggan kami.',
        'featured_link' => 'Lihat semua →',
        'how_title' => 'Cara belanja, gampang kok',
        'how_sub' => 'Daftar sekali, belanja berikutnya jadi lebih cepat.',
        'how1_title' => 'Masuk & pilih produk',
        'how1_desc' => 'Daftar gratis, lalu pilih warna atau ukuran yang kamu suka.',
        'how2_title' => 'Masuk keranjang',
        'how2_desc' => 'Klik “Masukkan keranjang”, boleh lanjut belanja.',
        'how3_title' => 'Pilih alamat & bayar',
        'how3_desc' => 'Alamat tersimpan. Bayar dengan QRIS, Virtual Account, atau e-wallet.',
        'how4_title' => 'Tunggu paketmu',
        'how4_desc' => 'Pantau status pesanan di menu Pesanan Saya.',
        'story_title' => 'Setiap simpul menyimpan cerita.',
        'story_btn' => 'Tanya lewat WhatsApp',
        'footer_tagline' => 'Alat, benang, dan karya crochet handmade. Dirajut pelan-pelan, dikirim dengan sepenuh hati.',
        'footer_credit' => 'Dibuat dengan cinta ♡',
    ];

    /** Susunan form admin: bagian => judul, saklar, dan kolom [label, jenis, panjang maksimal]. */
    public static function sections(): array
    {
        $path = fn (int $i) => [
            "path{$i}_title" => ["Kartu $i: judul", 'text', 80],
            "path{$i}_desc" => ["Kartu $i: deskripsi", 'text', 160],
            "path{$i}_cta" => ["Kartu $i: teks tautan", 'text', 60],
            "path{$i}_url" => ["Kartu $i: tujuan tautan", 'url', 255],
        ];
        $how = fn (int $i) => [
            "how{$i}_title" => ["Langkah $i: judul", 'text', 80],
            "how{$i}_desc" => ["Langkah $i: deskripsi", 'text', 200],
        ];

        return [
            'announce' => ['title' => 'Bar pengumuman (paling atas)',
                'toggles' => ['announce_on' => 'Tampilkan bar pengumuman', 'announce_link_on' => 'Tampilkan tautan di bar pengumuman'],
                'fields' => [
                    'announce_text' => ['Teks pengumuman', 'text', 200],
                    'announce_link_text' => ['Teks tautan', 'text', 80],
                    'announce_link_url' => ['Tujuan tautan', 'url', 255],
                ]],
            'hero' => ['title' => 'Bagian utama beranda (hero)',
                'toggles' => ['hero_btn2_on' => 'Tampilkan tombol kedua'],
                'fields' => [
                    'hero_badge' => ['Label kecil di atas judul', 'text', 80],
                    'hero_title_start' => ['Judul: bagian awal', 'text', 120],
                    'hero_title_hl' => ['Judul: bagian berwarna', 'text', 80],
                    'hero_title_end' => ['Judul: tanda baca penutup', 'text', 10],
                    'hero_sub' => ['Kalimat di bawah judul', 'area', 300],
                    'hero_btn1_text' => ['Tombol 1: teks', 'text', 40],
                    'hero_btn1_url' => ['Tombol 1: tujuan', 'url', 255],
                    'hero_btn2_text' => ['Tombol 2: teks', 'text', 40],
                    'hero_btn2_url' => ['Tombol 2: tujuan', 'url', 255],
                ]],
            'paths' => ['title' => 'Bagian "Hari ini mau ngapain?" (3 kartu)', 'toggles' => [],
                'fields' => ['paths_title' => ['Judul bagian', 'text', 100], 'paths_sub' => ['Kalimat pengantar', 'text', 200]]
                    + $path(1) + $path(2) + $path(3)],
            'shop' => ['title' => 'Kategori & produk favorit', 'toggles' => [],
                'fields' => [
                    'cats_title' => ['Judul bagian kategori', 'text', 100],
                    'featured_title' => ['Judul produk favorit', 'text', 100],
                    'featured_sub' => ['Kalimat pengantar produk favorit', 'text', 200],
                    'featured_link' => ['Teks tautan "lihat semua"', 'text', 40],
                ]],
            'how' => ['title' => 'Bagian cara belanja (4 langkah)', 'toggles' => [],
                'fields' => ['how_title' => ['Judul bagian', 'text', 100], 'how_sub' => ['Kalimat pengantar', 'text', 200]]
                    + $how(1) + $how(2) + $how(3) + $how(4)],
            'story' => ['title' => 'Cerita toko & footer', 'toggles' => [],
                'fields' => [
                    'story_title' => ['Judul cerita', 'text', 120],
                    'story_text' => ['Isi cerita', 'area', 600],
                    'story_btn' => ['Teks tombol WhatsApp', 'text', 40],
                    'footer_tagline' => ['Kalimat di footer', 'area', 300],
                    'footer_credit' => ['Teks kecil di footer (kanan)', 'text', 80],
                ]],
        ];
    }

    /** Semua kolom teks: key => [label, jenis, max]. */
    public static function fieldSpecs(): array
    {
        $out = [];
        foreach (self::sections() as $section) {
            $out += $section['fields'];
        }

        return $out;
    }

    public static function toggleKeys(): array
    {
        $keys = [];
        foreach (self::sections() as $section) {
            $keys = array_merge($keys, array_keys($section['toggles']));
        }

        return $keys;
    }

    // ---------- Pembaca ----------
    public static function text(string $key): string
    {
        $v = StoreSettings::get('site_'.$key);

        return $v !== null ? (string) $v : (string) (self::DEFAULTS[$key] ?? '');
    }

    public static function on(string $key): bool
    {
        return self::text($key) === '1';
    }

    /** Teks bawaan yang bergantung data lain (nama toko, batas gratis ongkir). */
    public static function defaultFor(string $key): string
    {
        return match ($key) {
            'announce_text' => self::freeShippingText(),
            'story_text' => self::storyDefault(),
            default => (string) (self::DEFAULTS[$key] ?? ''),
        };
    }

    private static function freeShippingText(): string
    {
        $min = StoreSettings::freeShippingMin();

        return $min > 0 ? 'Gratis ongkir untuk belanja Rp'.number_format($min, 0, ',', '.').' ke atas' : '';
    }

    private static function storyDefault(): string
    {
        return StoreSettings::name().' hadir untuk menemani perjalanan merajutmu, mulai dari memilih benang, belajar simpul pertama, sampai karya yang bisa kamu banggakan. Bingung memilih? Kami senang membantu.';
    }

    public static function announceText(): string
    {
        $v = StoreSettings::get('site_announce_text');

        return $v !== null ? (string) $v : self::freeShippingText();
    }

    public static function storyText(): string
    {
        $v = StoreSettings::get('site_story_text');

        return $v !== null ? (string) $v : self::storyDefault();
    }

    /** Alamat tautan yang aman: "/produk" (halaman toko) atau "https://...". */
    public static function link(string $key): string
    {
        $u = trim(self::text($key));

        if (preg_match('#^https?://#i', $u)) {
            return $u;
        }

        return url('/'.ltrim($u, '/'));
    }

    // ---------- Gambar ----------
    public static function imageUrl(string $key, ?string $fallback = null): ?string
    {
        $path = StoreSettings::get('site_'.$key);

        if ($path && Storage::disk('public')->exists($path)) {
            return asset('storage/'.$path);
        }

        return $fallback;
    }

    public static function logoUrl(): ?string
    {
        return self::imageUrl('logo');
    }

    public static function heroUrl(): string
    {
        return self::imageUrl('hero_image', asset('images/hero.jpg'));
    }
}
