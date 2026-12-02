<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

/**
 * Contoh produk dengan pilihan WARNA dan UKURAN terpisah, dan foto berbeda tiap warna.
 * Jalankan:  php artisan db:seed --class=VariantPhotoDemoSeeder
 * (aman diulang; hapus produk "Sweater Rajut 2 Warna" dari admin kalau sudah tidak perlu)
 */
class VariantPhotoDemoSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'baju-cardigan')->first() ?? Category::first();

        $product = Product::updateOrCreate(['slug' => 'sweater-rajut-2-warna'], [
            'category_id' => $category->id,
            'name' => 'Sweater Rajut 2 Warna',
            'description' => "Sweater rajut hangat dengan dua pilihan warna.\n\nPilih warna dan ukuran sesukamu. Foto ikut berganti sesuai warna yang dipilih.",
            'status' => 'active',
            'is_featured' => true,
        ]);

        // [path, warna (null = foto utama), utama?]
        $photos = [
            ['images/sweater_garis.jpg', null, true],
            ['images/sweater_hijau.jpg', null, false],
            ['images/sweater_garis.jpg', 'Maroon', false],
            ['images/sweater_hijau.jpg', 'Hijau', false],
        ];
        foreach ($photos as $i => [$path, $color, $primary]) {
            ProductImage::unguarded(fn () => ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'image_path' => $path, 'color' => $color],
                ['alt_text' => $product->name, 'is_primary' => $primary, 'sort_order' => $i]
            ));
        }

        // warna x ukuran: [stok per ukuran S, M, L]
        $stock = ['Maroon' => [5, 0, 3], 'Hijau' => [4, 6, 2]];
        foreach ($stock as $color => $perSize) {
            foreach (['S', 'M', 'L'] as $k => $size) {
                ProductVariant::updateOrCreate(['sku' => 'SWR-'.strtoupper(substr($color, 0, 3)).'-'.$size], [
                    'product_id' => $product->id,
                    'variant_name' => $color.' / '.$size,
                    'size' => $size,
                    'color' => $color,
                    'price' => $size === 'L' ? 329000 : 319000,
                    'stock' => $perSize[$k],
                    'weight_gram' => 500,
                    'is_active' => true,
                ]);
            }
        }
    }
}
