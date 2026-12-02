<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            'bahan-alat' => ['name' => 'Alat & Bahan', 'description' => 'Semua yang kamu butuhkan untuk mulai merajut.', 'children' => [
                'alat-crochet' => ['Alat Crochet', 'Hakpen, jarum, marker, dan perlengkapan lain.'],
                'benang-bahan' => ['Benang & Bahan', 'Benang katun, wol, dan bahan pelengkap.'],
            ]],
            'karya-jadi' => ['name' => 'Karya Jadi', 'description' => 'Produk crochet handmade, siap dipakai atau dihadiahkan.', 'children' => [
                'gantungan' => ['Gantungan', 'Gantungan kunci dan tas crochet.'],
                'boneka' => ['Boneka', 'Boneka amigurumi buatan tangan.'],
                'baju-cardigan' => ['Baju & Cardigan', 'Cardigan, sweater, dan outer rajut.'],
                'sepatu-tas' => ['Sepatu & Tas', 'Sepatu bayi dan tas rajut.'],
            ]],
        ];

        $order = 1;
        foreach ($groups as $slug => $g) {
            $parent = Category::updateOrCreate(['slug' => $slug], [
                'parent_id' => null, 'name' => $g['name'], 'description' => $g['description'],
                'is_active' => true, 'sort_order' => $order++,
            ]);

            $childOrder = 1;
            foreach ($g['children'] as $childSlug => [$name, $desc]) {
                Category::updateOrCreate(['slug' => $childSlug], [
                    'parent_id' => $parent->id, 'name' => $name, 'description' => $desc,
                    'is_active' => true, 'sort_order' => $childOrder++,
                ]);
            }
        }
    }
}
