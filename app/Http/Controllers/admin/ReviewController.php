<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index(Request $r)
    {
        $q = Review::with(['product.images', 'user'])->latest();
        if ($k = $r->q) {
            $q->where(fn ($w) => $w->whereHas('product', fn ($p) => $p->where('name', 'like', "%$k%"))
                ->orWhereHas('user', fn ($u) => $u->where('username', 'like', "%$k%")));
        }
        if ($r->rating) $q->where('rating', $r->rating);
        if ($r->status) $q->where('status', $r->status);

        return view('admin.reviews.index', [
            'reviews' => $q->paginate(8)->withQueryString(),
            'total' => Review::count(),
            'avg' => round((float) Review::avg('rating'), 1),
            'pending' => Review::where('status', 'pending')->count(),
            'hidden' => Review::where('status', 'hidden')->count(),
            'dist' => Review::selectRaw('rating, count(*) as c')->groupBy('rating')->pluck('c', 'rating'),
        ]);
    }

    public function updateStatus(Request $r, Review $review)
    {
        $data = $r->validate(['status' => ['required', 'in:pending,published,hidden']]);
        $review->update($data);

        return back()->with('ok', 'Status ulasan diperbarui.');
    }
}
