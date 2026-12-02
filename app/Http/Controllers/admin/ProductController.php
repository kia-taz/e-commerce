<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use App\Models\{Category, Product, ProductImage, ProductVariant};
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $r)
    {
        $q = Product::with(['category', 'images', 'variants'])
            ->withMin('variants', 'price')->withSum('variants', 'stock')->latest();

        if ($k = $r->q) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$k%")
                ->orWhereHas('variants', fn ($v) => $v->where('sku', 'like', "%$k%")));
        }
        if ($r->category_id) $q->where('category_id', $r->category_id);
        if ($r->status) $q->where('status', $r->status);

        return view('admin.products.index', [
            'products' => $q->paginate(8)->withQueryString(),
            'counts' => Product::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
            'categories' => Category::withCount('products')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => null, 'categories' => $this->categories()]);
    }

    public function store(Request $r)
    {
        $data = $this->validated($r);

        $product = DB::transaction(function () use ($r, $data) {
            $product = Product::create($this->productAttributes($data, $r));
            foreach ($data['variants'] as $v) {
                $product->variants()->create($this->variantAttributes($v));
            }
            $this->storeImages($r, $product);
            return $product;
        });

        return redirect()->route('admin.products.index')->with('ok', "Produk \"{$product->name}\" berhasil ditambahkan.");
    }

    public function edit(Product $product)
    {
        $product->load(['variants', 'images']);
        return view('admin.products.form', ['product' => $product, 'categories' => $this->categories()]);
    }

    public function update(Request $r, Product $product)
    {
        $data = $this->validated($r, $product);
        $warning = null;

        DB::transaction(function () use ($r, $data, $product, &$warning) {
            $attrs = $this->productAttributes($data, $r, $product);
            $product->update($attrs);

            // Varian: perbarui, tambah, atau hapus
            $keep = 0;
            foreach ($r->input('variants', []) as $v) {
                $existing = ! empty($v['id']) ? $product->variants()->find($v['id']) : null;
                if (! empty($v['_delete'])) {
                    if ($existing) {
                        try {
                            $existing->delete();
                        } catch (QueryException $e) {
                            $existing->update(['is_active' => false]);
                            $warning = 'Sebagian varian masih ada di keranjang pelanggan, jadi hanya dinonaktifkan.';
                            $keep++;
                        }
                    }
                    continue;
                }
                $keep++;
                $attrs = $this->variantAttributes($v);
                $existing ? $existing->update($attrs) : $product->variants()->create($attrs);
            }

            // Hapus gambar yang dipilih, tambah gambar baru
            foreach ($product->images()->whereIn('id', (array) $r->input('delete_images', []))->get() as $img) {
                Storage::disk('public')->delete($img->image_path);
                $img->delete();
            }
            // Warna untuk setiap foto yang sudah ada (kosong = foto utama / umum)
            if (Schema::hasColumn('product_image', 'color')) {
                foreach ((array) $r->input('image_color', []) as $imgId => $color) {
                    $color = trim((string) $color);
                    ProductImage::where('product_id', $product->id)->where('id', (int) $imgId)
                        ->update(['color' => $color !== '' ? Str::limit($color, 50, '') : null]);
                }
            }
            $this->storeImages($r, $product);

            // Pastikan tepat satu gambar utama
            $primary = $r->input('primary_image');
            $images = $product->images()->orderBy('sort_order')->orderBy('id')->get();
            $main = $images->firstWhere('id', (int) $primary) ?? $images->firstWhere('is_primary', true) ?? ($images->first(fn ($i) => empty($i->color)) ?? $images->first());
            foreach ($images as $img) {
                $img->update(['is_primary' => $main && $img->id === $main->id]);
            }
        });

        $redirect = redirect()->route('admin.products.index')->with('ok', "Produk \"{$product->name}\" berhasil diperbarui.");
        return $warning ? $redirect->with('error', $warning) : $redirect;
    }

    public function archive(Product $product)
    {
        $product->update(['status' => 'archived']);
        return back()->with('ok', "Produk \"{$product->name}\" diarsipkan.");
    }

    public function destroy(Product $product)
    {
        try {
            $paths = $product->images()->pluck('image_path');
            $product->delete();
            Storage::disk('public')->delete($paths->all());
        } catch (QueryException $e) {
            return back()->with('error', 'Produk tidak bisa dihapus karena masih ada di keranjang pelanggan. Arsipkan saja produk ini.');
        }

        return redirect()->route('admin.products.index')->with('ok', 'Produk dihapus.');
    }

    private function categories()
    {
        return Category::with('parent')->where('is_active', true)->orderBy('name')->get();
    }

    private function validated(Request $r, ?Product $product = null): array
    {
        // Samakan penulisan warna & ukuran (Nila = nila) supaya tidak jadi dua pilihan terpisah di toko
        $colorMap = [];
        $sizeMap = [];
        $canon = function (array &$map, $val) {
            $val = trim(preg_replace('/\s+/', ' ', (string) $val));

            return $val === '' ? null : ($map[mb_strtolower($val)] ??= $val);
        };
        $r->merge(['variants' => collect($r->input('variants', []))->map(function ($v) use ($canon, &$colorMap, &$sizeMap) {
            $v['color'] = $canon($colorMap, $v['color'] ?? null);
            $v['size'] = $canon($sizeMap, $v['size'] ?? null);

            return $v;
        })->all()]);

        $rules = [
            'name' => ['required', 'max:150'],
            'slug' => ['nullable', 'max:190', Rule::unique('products', 'slug')->ignore($product?->id)],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable'],
            'status' => ['required', 'in:draft,active,archived'],
            'images.*' => ['nullable', 'image', 'max:4096'],
            'new_photos' => ['nullable', 'array'],
            'new_photos.*.color' => ['nullable', 'string', 'max:50'],
            'new_photos.*.files.*' => ['nullable', 'image', 'max:4096'],
        ];

        $variants = collect($r->input('variants', []))->reject(fn ($v) => ! empty($v['_delete']));
        if ($variants->isEmpty()) {
            throw ValidationException::withMessages(['variants' => 'Produk minimal punya satu varian.']);
        }
        foreach ($r->input('variants', []) as $i => $v) {
            if (! empty($v['_delete'])) continue;
            $rules["variants.$i.sku"] = ['required', 'max:100', 'distinct', Rule::unique('product_variants', 'sku')->ignore($v['id'] ?? null)];
            $rules["variants.$i.variant_name"] = ['required', 'max:100'];
            $rules["variants.$i.size"] = ['nullable', 'max:30', 'not_regex:/[,;\/]/'];
            $rules["variants.$i.color"] = ['nullable', 'max:50', 'not_regex:/[,;\/]/'];
            $rules["variants.$i.price"] = ['required', 'integer', 'min:0'];
            $rules["variants.$i.stock"] = ['required', 'integer', 'min:0'];
            $rules["variants.$i.weight_gram"] = ['nullable', 'integer', 'min:0'];
        }

        $data = $r->validate($rules, [
            'variants.*.size.not_regex' => 'Satu baris hanya boleh satu ukuran. Untuk banyak ukuran, pakai "Buat varian otomatis" di atas tabel varian.',
            'variants.*.color.not_regex' => 'Satu baris hanya boleh satu warna. Untuk banyak warna, pakai "Buat varian otomatis" di atas tabel varian.',
            'new_photos.*.files.*.image' => 'Foto harus berupa gambar (JPG, PNG, atau WEBP).',
            'new_photos.*.files.*.max' => 'Ukuran satu foto maksimal 4 MB.',
            'new_photos.*.files.*.uploaded' => 'Foto gagal diunggah. Ukuran file mungkin melebihi batas server (upload_max_filesize di php.ini).',
        ], ['name' => 'nama produk', 'category_id' => 'kategori']);
        $data['variants'] = $variants->all();

        // Satu kombinasi warna + ukuran tidak boleh muncul dua kali
        $seen = [];
        foreach ($data['variants'] as $v) {
            $key = mb_strtolower((string) ($v['color'] ?? '')).'|'.mb_strtolower((string) ($v['size'] ?? ''));
            if ($key === '|') {
                continue;
            }
            if (isset($seen[$key])) {
                throw ValidationException::withMessages(['variants' => 'Kombinasi warna "'.($v['color'] ?? '-').'" dan ukuran "'.($v['size'] ?? '-').'" muncul lebih dari sekali. Hapus salah satunya.']);
            }
            $seen[$key] = true;
        }

        return $data;
    }

    private function productAttributes(array $data, Request $r, ?Product $product = null): array
    {
        $slug = $data['slug'] ?: ($product?->slug ?? Str::slug($data['name']) . '-' . Str::lower(Str::random(4)));

        return [
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'status' => $data['status'],
            'is_featured' => $r->boolean('is_featured'),
        ];
    }

    private function variantAttributes(array $v): array
    {
        return [
            'sku' => $v['sku'],
            'variant_name' => $v['variant_name'],
            'size' => $v['size'] ?? null,
            'color' => $v['color'] ?? null,
            'price' => (int) $v['price'],
            'stock' => (int) $v['stock'],
            'weight_gram' => (int) ($v['weight_gram'] ?? 0),
            'is_active' => ! empty($v['is_active']),
        ];
    }

    /** Simpan foto baru. Setiap kelompok = satu warna + beberapa file (warna kosong = foto utama). */
    private function storeImages(Request $r, Product $product): void
    {
        $hasColor = Schema::hasColumn('product_image', 'color');
        $order = (int) $product->images()->max('sort_order');
        $hasPrimary = $product->images()->where('is_primary', true)->exists();

        $groups = [];
        foreach ((array) $r->file('new_photos', []) as $i => $group) {
            $files = $group['files'] ?? [];
            $groups[] = [trim((string) $r->input("new_photos.$i.color")), is_array($files) ? $files : [$files]];
        }
        if ($r->hasFile('images')) { // form versi lama
            $groups[] = [trim((string) $r->input('new_image_color')), (array) $r->file('images')];
        }

        foreach ($groups as [$colorRaw, $files]) {
            $color = ($hasColor && $colorRaw !== '') ? Str::limit($colorRaw, 50, '') : null;

            foreach ($files as $file) {
                if (! $file instanceof UploadedFile || ! $file->isValid()) {
                    continue;
                }

                $attrs = [
                    'image_path' => $file->store('products', 'public'),
                    'alt_text' => $product->name,
                    // Hanya foto umum (tanpa warna) yang bisa jadi foto utama
                    'is_primary' => ! $hasPrimary && $color === null,
                    'sort_order' => ++$order,
                ];
                if ($hasColor) {
                    $attrs['color'] = $color;
                }
                $product->images()->forceCreate($attrs);
                if ($color === null) {
                    $hasPrimary = true;
                }
            }
        }
    }
}
