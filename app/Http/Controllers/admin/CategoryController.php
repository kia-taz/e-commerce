<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $r)
    {
        $q = Category::with('parent')->withCount(['products', 'children'])->orderBy('sort_order')->orderBy('name');
        if ($k = $r->q) $q->where(fn ($w) => $w->where('name', 'like', "%$k%")->orWhere('slug', 'like', "%$k%"));
        if ($r->parent_id) $q->where('parent_id', $r->parent_id);
        if ($r->status === 'active') $q->where('is_active', true);
        if ($r->status === 'inactive') $q->where('is_active', false);

        $editing = $r->filled('edit') ? Category::find($r->edit) : null;

        return view('admin.categories.index', [
            'categories' => $q->paginate(10)->withQueryString(),
            'editing' => $editing,
            'parents' => Category::whereNull('parent_id')->when($editing, fn ($x) => $x->where('id', '!=', $editing->id))->orderBy('name')->get(),
            'total' => Category::count(),
            'active' => Category::where('is_active', true)->count(),
            'subs' => Category::whereNotNull('parent_id')->count(),
            'latest' => \App\Models\Product::with('images')->withMin('variants', 'price')->latest()->take(3)->get(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $this->validated($r);
        Category::create($data);

        return redirect()->route('admin.categories.index')->with('ok', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $r, Category $category)
    {
        $category->update($this->validated($r, $category));

        return redirect()->route('admin.categories.index')->with('ok', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh produk. Pindahkan atau hapus produknya dulu.');
        }
        if ($category->children()->exists()) {
            return back()->with('error', 'Kategori ini punya sub-kategori. Hapus sub-kategorinya dulu.');
        }
        $category->delete();

        return redirect()->route('admin.categories.index')->with('ok', 'Kategori dihapus.');
    }

    private function validated(Request $r, ?Category $category = null): array
    {
        $data = $r->validate([
            'name' => ['required', 'max:100'],
            'slug' => ['nullable', 'max:150', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'parent_id' => ['nullable', 'exists:categories,id', Rule::notIn([$category?->id])],
            'description' => ['nullable'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], ['name' => 'nama kategori']);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $r->boolean('is_active');

        return $data;
    }
}
