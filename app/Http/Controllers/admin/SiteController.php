<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Setting;
use App\Support\Site;
use App\Support\StoreSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Menu "Edit Toko": logo, foto, teks, dan teks beranda. */
class SiteController extends Controller
{
    private const IMAGES = ['logo', 'hero_image'];

    public function index()
    {
        $links = collect(['/produk', '/produk?kategori=bahan-alat', '/produk?kategori=karya-jadi', '/keranjang', '/masuk', '/daftar'])
            ->merge(Category::where('is_active', true)->pluck('slug')->map(fn ($s) => '/produk?kategori='.$s))
            ->unique()->values();

        return view('admin.site.index', [
            'sections' => Site::sections(),
            'links' => $links,
            'stored' => Setting::pluck('value', 'key'),
        ]);
    }

    public function update(Request $r)
    {
        $rules = [
            'toggle' => ['nullable', 'array'],
            'site' => ['nullable', 'array'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ];
        foreach (Site::fieldSpecs() as $key => [$label, $type, $max]) {
            $rules["site.$key"] = array_filter(['nullable', 'string', "max:$max", $type === 'url' ? 'regex:#^(/|https?://)#' : null]);
        }

        $data = $r->validate($rules, [
            'site.*.regex' => 'Tautan harus diawali "/" (halaman toko, contoh /produk) atau "https://".',
            'site.*.max' => 'Teks terlalu panjang.',
            'logo.image' => 'Logo harus berupa gambar (JPG, PNG, atau WEBP).',
            'logo.max' => 'Ukuran logo maksimal 4 MB.',
            'hero_image.image' => 'Foto hero harus berupa gambar (JPG, PNG, atau WEBP).',
            'hero_image.max' => 'Ukuran foto hero maksimal 4 MB.',
        ]);

        foreach (array_keys(Site::fieldSpecs()) as $key) {
            $value = trim((string) ($data['site'][$key] ?? ''));
            Setting::put('site_'.$key, $value !== '' ? $value : null);
        }
        foreach (Site::toggleKeys() as $key) {
            Setting::put('site_'.$key, (($data['toggle'][$key] ?? '1') === '1') ? '1' : '0');
        }

        foreach (self::IMAGES as $key) {
            $old = StoreSettings::get('site_'.$key);
            if ($r->boolean('remove_'.$key)) {
                $this->deleteImage($old);
                Setting::put('site_'.$key, null);
            } elseif ($r->hasFile($key)) {
                $path = $r->file($key)->store('site', 'public');
                $this->deleteImage($old);
                Setting::put('site_'.$key, $path);
            }
        }

        return redirect()->route('admin.site.index')->with('ok', 'Tampilan toko disimpan. Buka toko untuk melihat hasilnya.');
    }

    /** Kembalikan semua teks, gambar, dan warna ke bawaan. */
    public function reset()
    {
        foreach (self::IMAGES as $key) {
            $this->deleteImage(StoreSettings::get('site_'.$key));
        }
        Setting::where('key', 'like', 'site\\_%')->delete();

        return redirect()->route('admin.site.index')->with('ok', 'Tampilan toko dikembalikan ke bawaan.');
    }

    private function deleteImage($path): void
    {
        if ($path && str_starts_with($path, 'site/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
