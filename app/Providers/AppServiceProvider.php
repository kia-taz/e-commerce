<?php

namespace App\Providers;

use App\Models\Shipment;
use App\Services\UserCart;
use App\Support\TrackingNumber;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\ValidationException;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(UserCart::class);
    }

    public function boot(): void
    {
        // Sesi ADMIN dan sesi TOKO dipisah: dua cookie berbeda di browser yang sama,
        // jadi admin dan pelanggan bisa login bersamaan tanpa saling mengeluarkan.
        if (! $this->app->runningInConsole() && request()->is('admin', 'admin/*', 'login', 'logout')) {
            config(['session.cookie' => 'kaitkhad_admin_session']);
        }

        // Nomor resi harus unik. Kosong = dibuat otomatis (atau tetap memakai nomor lama kalau sudah ada).
        Shipment::saving(function (Shipment $shipment) {
            $number = strtoupper(trim((string) $shipment->tracking_number));

            if ($number === '') {
                $old = trim((string) $shipment->getOriginal('tracking_number'));
                $number = $old !== '' ? $old : TrackingNumber::generate($shipment->courier_name);
            }

            $duplicate = Shipment::where('tracking_number', $number)
                ->when($shipment->exists, fn ($q) => $q->where('id', '!=', $shipment->id))
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'tracking_number' => 'No. resi "'.$number.'" sudah dipakai pengiriman lain. Nomor resi harus unik.',
                ]);
            }

            $shipment->tracking_number = $number;
        });

        // Dipakai di Blade lama: @rupiah($angka)  =>  Rp1.250.000
        Blade::directive('rupiah', fn ($expr) => "<?php echo 'Rp' . number_format((int) ({$expr}), 0, ',', '.'); ?>");
    }
}
