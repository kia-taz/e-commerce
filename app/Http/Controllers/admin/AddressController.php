<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Address;

class AddressController extends Controller
{
    public function index(Request $r)
    {
        $q = Address::with('user')->latest();
        if ($k = $r->q) {
            $q->where(fn ($w) => $w->where('recipient_name', 'like', "%$k%")->orWhere('city', 'like', "%$k%")->orWhere('postal_code', 'like', "%$k%"));
        }
        if ($r->province) $q->where('province', $r->province);
        if ($r->city) $q->where('city', $r->city);

        return view('admin.addresses.index', [
            'addresses' => $q->paginate(8)->withQueryString(),
            'total' => Address::count(),
            'default' => Address::where('is_default', true)->count(),
            'cities' => Address::distinct('city')->count('city'),
            'incomplete' => Address::whereNull('postal_code')->count(),
            'provinces' => Address::selectRaw('province, count(*) as c')->groupBy('province')->orderByDesc('c')->pluck('c', 'province'),
            'cityList' => Address::select('city')->distinct()->orderBy('city')->pluck('city'),
        ]);
    }
}
