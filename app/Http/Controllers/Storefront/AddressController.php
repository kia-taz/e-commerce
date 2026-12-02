<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AddressController extends Controller
{
    public const LABELS = ['Rumah', 'Kantor', 'Apartemen', 'Kos', 'Lainnya'];

    private function mine(Request $request, int $id): Address
    {
        return Address::where('user_id', $request->user()->id)->findOrFail($id);
    }

    public function index(Request $request): View
    {
        $addresses = Address::where('user_id', $request->user()->id)->orderByDesc('is_default')->orderBy('id')->get();

        return view('storefront.account.addresses', compact('addresses'));
    }

    public function create(Request $request): View
    {
        return view('storefront.account.address-form', [
            'address' => null,
            'labels' => self::LABELS,
            'next' => $request->query('next'),
            'isFirst' => ! Address::where('user_id', $request->user()->id)->exists(),
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $userId = $request->user()->id;

        DB::transaction(function () use ($data, $userId) {
            $isFirst = ! Address::where('user_id', $userId)->exists();
            $makeDefault = $isFirst || $data['is_default'];
            if ($makeDefault) {
                Address::where('user_id', $userId)->update(['is_default' => false]);
            }

            $address = new Address();
            $address->forceFill(array_merge($data, ['user_id' => $userId, 'is_default' => $makeDefault]))->save();
        });

        if ($request->input('next') === 'checkout') {
            return redirect()->route('checkout.show')->with('status', 'Alamat tersimpan. Lanjutkan checkout ya.');
        }

        return redirect()->route('addresses.index')->with('status', 'Alamat baru sudah disimpan.');
    }

    public function edit(Request $request, int $address): View
    {
        return view('storefront.account.address-form', [
            'address' => $this->mine($request, $address),
            'labels' => self::LABELS,
            'next' => null,
            'isFirst' => false,
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request, int $address): RedirectResponse
    {
        $model = $this->mine($request, $address);
        $data = $this->validated($request);

        DB::transaction(function () use ($model, $data, $request) {
            if ($data['is_default']) {
                Address::where('user_id', $request->user()->id)->where('id', '!=', $model->id)->update(['is_default' => false]);
            }
            // Alamat utama tidak bisa "dilepas" begitu saja: pilih alamat lain sebagai utama
            $data['is_default'] = $data['is_default'] || $model->is_default;
            $model->forceFill($data)->save();
        });

        return redirect()->route('addresses.index')->with('status', 'Alamat sudah diperbarui.');
    }

    public function makeDefault(Request $request, int $address): RedirectResponse
    {
        $model = $this->mine($request, $address);

        DB::transaction(function () use ($model, $request) {
            Address::where('user_id', $request->user()->id)->update(['is_default' => false]);
            $model->forceFill(['is_default' => true])->save();
        });

        return back()->with('status', 'Alamat utama diganti.');
    }

    public function destroy(Request $request, int $address): RedirectResponse
    {
        $model = $this->mine($request, $address);
        $wasDefault = $model->is_default;
        $model->delete();

        if ($wasDefault) {
            Address::where('user_id', $request->user()->id)->orderBy('id')->first()?->forceFill(['is_default' => true])->save();
        }

        return redirect()->route('addresses.index')->with('status', 'Alamat dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'label' => ['required', Rule::in(self::LABELS)],
            'recipient_name' => ['required', 'string', 'max:100'],
            'num_phone' => ['required', 'regex:/^[0-9+\-\s]{9,18}$/'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'address_line' => ['required', 'string', 'max:500'],
            'is_default' => ['nullable', 'boolean'],
        ], [
            'required' => ':attribute wajib diisi.',
            'num_phone.regex' => 'Nomor WhatsApp belum benar (contoh: 081234567890).',
        ], [
            'label' => 'Label alamat',
            'recipient_name' => 'Nama penerima',
            'num_phone' => 'Nomor WhatsApp',
            'province' => 'Provinsi',
            'city' => 'Kota / kabupaten',
            'district' => 'Kecamatan',
            'address_line' => 'Alamat lengkap',
        ]);

        $data['is_default'] = $request->boolean('is_default');
        $data['postal_code'] = $data['postal_code'] ?? null;

        return $data;
    }
}
