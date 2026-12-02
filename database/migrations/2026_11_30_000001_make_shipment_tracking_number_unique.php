<?php

use App\Support\TrackingNumber;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kosong -> NULL (NULL boleh banyak, string kosong tidak)
        DB::table('shipments')->where('tracking_number', '')->update(['tracking_number' => null]);

        // Nomor resi yang kembar: yang paling awal tetap, sisanya diberi nomor baru
        $duplicates = DB::table('shipments')->whereNotNull('tracking_number')
            ->groupBy('tracking_number')->havingRaw('COUNT(*) > 1')->pluck('tracking_number');

        foreach ($duplicates as $number) {
            $rows = DB::table('shipments')->where('tracking_number', $number)->orderBy('id')->get();
            foreach ($rows->skip(1) as $row) {
                DB::table('shipments')->where('id', $row->id)->update([
                    'tracking_number' => TrackingNumber::generate($row->courier_name),
                    'updated_at' => now(),
                ]);
            }
        }

        if (! Schema::hasIndex('shipments', 'shipments_tracking_number_unique')) {
            Schema::table('shipments', function (Blueprint $table) {
                $table->unique('tracking_number', 'shipments_tracking_number_unique');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex('shipments', 'shipments_tracking_number_unique')) {
            Schema::table('shipments', function (Blueprint $table) {
                $table->dropUnique('shipments_tracking_number_unique');
            });
        }
    }
};
