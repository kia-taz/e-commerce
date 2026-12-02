<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

/**
 * Produk contoh untuk toko crochet. Ganti nama, harga, dan foto sesuai produk aslimu.
 * Foto ditaruh di public/images lalu ditulis sebagai 'images/nama-file.jpg'.
 * Produk tanpa foto akan tampil dengan gambar pengganti yang lucu.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // [kategori, slug, nama, deskripsi, unggulan?, foto, [ [sku, nama varian, ukuran, warna, harga, stok, berat], ... ]]
        $products = [
            ['alat-crochet', 'starter-kit-crochet-pemula', 'Starter Kit Crochet Pemula',
                "Paket lengkap untuk yang baru mau mulai. Isinya hakpen ergonomis, 3 gulung benang katun, jarum tapestry, stitch marker, dan panduan bergambar untuk membuat karya pertamamu.\n\nTidak perlu bingung memilih alat satu per satu.",
                true, 'images/hakpen.png', [
                    ['KIT-PST', 'Warna Pastel', null, 'Pastel', 149000, 25, 450],
                    ['KIT-ERT', 'Warna Earth', null, 'Earth', 149000, 18, 450],
                ]],
            ['alat-crochet', 'set-hakpen-ergonomis', 'Set Hakpen Ergonomis Warna-warni',
                'Gagang empuk anti pegal dan warna berbeda tiap ukuran, jadi mudah dikenali. Nyaman dipakai berjam-jam.',
                false, 'images/hakpen.png', [
                    ['HKP-5', 'Set 5 ukuran', '2.0 - 4.0 mm', null, 89000, 30, 150],
                    ['HKP-9', 'Set 9 ukuran', '2.0 - 6.0 mm', null, 135000, 20, 220],
                ]],
            ['benang-bahan', 'benang-katun-lembut', 'Benang Katun Lembut',
                'Benang katun halus dan tidak mudah kusut, cocok untuk pemula, amigurumi, dan aksesori. Berat 50 gram per gulung.',
                true, 'images/benangkatun.png', [
                    ['BNG-KRM', 'Krem', null, 'Krem', 18000, 60, 50],
                    ['BNG-PCH', 'Peach', null, 'Peach', 18000, 45, 50],
                    ['BNG-SGE', 'Sage', null, 'Sage', 18000, 40, 50],
                    ['BNG-LLC', 'Lilac', null, 'Lilac', 18000, 0, 50],
                ]],
            ['benang-bahan', 'benang-wol-lembut', 'Benang Wol Lembut',
                'Benang wol hangat dan empuk untuk cardigan, syal, dan topi. Tekstur halus di kulit.',
                false, 'images/benangwol.png', [
                    ['WOL-PTH', 'Putih Biru', null, 'Putih Biru', 32000, 35, 100],
                ]],
            ['gantungan', 'gantungan-kunci-bunga', 'Gantungan Kunci Bunga Crochet',
                'Gantungan kunci bunga mungil, dirajut tangan satu per satu. Manis untuk hadiah kecil.',
                true, null, [
                    ['GTG-PNK', 'Pink', null, 'Pink', 25000, 40, 30],
                    ['GTG-KNG', 'Kuning', null, 'Kuning', 25000, 40, 30],
                    ['GTG-LLC', 'Lilac', null, 'Lilac', 25000, 40, 30],
                ]],
            ['boneka', 'boneka-kelinci-amigurumi', 'Boneka Kelinci Amigurumi',
                'Boneka kelinci lembut dari benang katun, aman untuk dipeluk. Tinggi sekitar 20 cm.',
                true, null, [
                    ['BNK-KRM', 'Krem', null, 'Krem', 95000, 12, 120],
                    ['BNK-PNK', 'Pink', null, 'Pink', 95000, 10, 120],
                ]],
            ['baju-cardigan', 'cardigan-rajut-pink', 'Cardigan Rajut Pink',
                'Cardigan rajut lembut dengan kancing depan. Hangat tapi tidak gerah, mudah dipadukan.',
                true, 'images/outer_rajut.jpg', [
                    ['CRD-S', 'Pink / S', 'S', 'Pink', 289000, 5, 450],
                    ['CRD-M', 'Pink / M', 'M', 'Pink', 289000, 8, 480],
                    ['CRD-L', 'Pink / L', 'L', 'Pink', 299000, 4, 520],
                ]],
            ['baju-cardigan', 'sweater-rajut-garis', 'Sweater Rajut Garis',
                'Sweater rajut kerah polo dengan motif garis hangat. Pas untuk gaya santai maupun rapi.',
                false, 'images/sweater_garis.jpg', [
                    ['SWT-GRS-M', 'Maroon Krem / M', 'M', 'Maroon Krem', 319000, 6, 500],
                    ['SWT-GRS-L', 'Maroon Krem / L', 'L', 'Maroon Krem', 319000, 3, 540],
                ]],
            ['baju-cardigan', 'sweater-rajut-hijau', 'Sweater Rajut Hijau Sage',
                'Sweater rajut warna hijau lembut dengan tekstur rib yang cantik. Nyaman dipakai seharian.',
                false, 'images/sweater_hijau.jpg', [
                    ['SWT-HJU-S', 'Hijau / S', 'S', 'Hijau', 299000, 5, 450],
                    ['SWT-HJU-M', 'Hijau / M', 'M', 'Hijau', 299000, 7, 480],
                ]],
            ['sepatu-tas', 'sepatu-bayi-rajut', 'Sepatu Bayi Rajut',
                'Sepatu bayi rajut yang hangat dan lembut, dengan tali kecil yang manis. Cocok untuk hadiah kelahiran.',
                false, 'images/sepatu.png', [
                    ['SPB-06', '0 - 6 bulan', '0-6 bln', 'Krem', 65000, 15, 60],
                    ['SPB-612', '6 - 12 bulan', '6-12 bln', 'Krem', 69000, 10, 70],
                ]],
            ['sepatu-tas', 'tas-rajut-bunga', 'Tas Rajut Bunga',
                'Tas jaring crochet dengan hiasan bunga timbul. Ringan, lega, dan cantik untuk jalan santai.',
                true, 'images/putih.PNG', [
                    ['TAS-PTH', 'Putih', null, 'Putih', 185000, 6, 350],
                ]],
            ['baju-cardigan', 'set-baju-bayi-rajut', 'Set Baju Bayi Rajut',
                'Set baju bayi rajut warna peach lembut. Bahan halus dan hangat untuk kulit si kecil.',
                false, 'images/setbayi.png', [
                    ['BYI-06', '0 - 6 bulan', '0-6 bln', 'Peach', 175000, 8, 200],
                ]],
        ];

        foreach ($products as [$catSlug, $slug, $name, $desc, $featured, $image, $variants]) {
            $category = Category::where('slug', $catSlug)->firstOrFail();

            $product = Product::updateOrCreate(['slug' => $slug], [
                'category_id' => $category->id,
                'name' => $name,
                'description' => $desc,
                'status' => 'active',
                'is_featured' => $featured,
            ]);

            if ($image) {
                ProductImage::updateOrCreate(
                    ['product_id' => $product->id, 'image_path' => $image],
                    ['alt_text' => $name, 'is_primary' => true, 'sort_order' => 0]
                );
            }

            foreach ($variants as [$sku, $variantName, $size, $color, $price, $stock, $weight]) {
                ProductVariant::updateOrCreate(['sku' => $sku], [
                    'product_id' => $product->id,
                    'variant_name' => $variantName,
                    'size' => $size,
                    'color' => $color,
                    'price' => $price,
                    'stock' => $stock,
                    'weight_gram' => $weight,
                    'is_active' => true,
                ]);
            }
        }
    }
}
