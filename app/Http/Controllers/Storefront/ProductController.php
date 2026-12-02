<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /** Query dasar: produk aktif + foto + varian aktif. */
    private function baseQuery()
    {
        return Product::query()
            ->where('status', 'active')
            ->with([
                'category:id,name,slug',
                'images' => fn ($q) => $q->orderByDesc('is_primary')->orderBy('sort_order'),
                'variants' => fn ($q) => $q->where('is_active', true),
            ]);
    }

    public function home(): View
    {
        $featured = $this->baseQuery()->where('is_featured', true)->latest()->take(4)->get();

        // Lengkapi sampai 8 produk dengan produk terbaru
        $more = $this->baseQuery()
            ->whereNotIn('id', $featured->pluck('id'))
            ->latest()->take(12 - $featured->count())->get();

        $categories = Category::query()
            ->where('is_active', true)->whereNotNull('parent_id')
            ->withCount(['products' => fn ($q) => $q->where('status', 'active')])
            ->orderBy('sort_order')->get();

        return view('storefront.home', [
            'products' => $featured->concat($more),
            'categories' => $categories,
        ]);
    }

    public function index(Request $request): View
    {
        $groups = Category::query()
            ->where('is_active', true)->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->orderBy('sort_order')->get();

        $selected = $request->query('kategori');
        $activeGroup = null;
        $activeChild = null;
        $categoryIds = null;

        if ($selected) {
            $found = Category::where('slug', $selected)->where('is_active', true)->first();
            if ($found) {
                if ($found->parent_id === null) {
                    $activeGroup = $found;
                    $categoryIds = $found->children()->pluck('id')->push($found->id);
                } else {
                    $activeChild = $found;
                    $activeGroup = $groups->firstWhere('id', $found->parent_id);
                    $categoryIds = collect([$found->id]);
                }
            }
        }

        $search = trim((string) $request->query('q', ''));
        $sort = $request->query('urut', 'terbaru');

        $query = $this->baseQuery()
            ->withMin(['variants as sort_price' => fn ($q) => $q->where('is_active', true)], 'price');

        if ($categoryIds) {
            $query->whereIn('category_id', $categoryIds);
        }
        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        match ($sort) {
            'termurah' => $query->orderBy('sort_price'),
            'termahal' => $query->orderByDesc('sort_price'),
            default => $query->latest(),
        };

        return view('storefront.catalog', [
            'products' => $query->get(),
            'groups' => $groups,
            'activeGroup' => $activeGroup,
            'activeChild' => $activeChild,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->status === 'active', 404);

        $product->load([
            'category:id,name,slug,parent_id',
            'images' => fn ($q) => $q->orderByDesc('is_primary')->orderBy('sort_order'),
            'variants' => fn ($q) => $q->where('is_active', true)->orderBy('id'),
        ]);

        $related = $this->baseQuery()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()->take(4)->get();

        return view('storefront.product', compact('product', 'related'));
    }
}
