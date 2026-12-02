<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('refunds')) {
            Schema::create('refunds', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('order_id')->index();
                $table->unsignedInteger('payment_id')->nullable();
                $table->unsignedInteger('user_id')->index();
                $table->unsignedInteger('amount');
                $table->string('reason', 120);
                $table->text('note')->nullable();
                $table->enum('status', ['requested', 'approved', 'rejected'])->default('requested')->index();
                $table->text('admin_note')->nullable();
                $table->unsignedInteger('processed_by')->nullable();
                $table->dateTime('processed_at')->nullable();
                $table->timestamps();
            });
        }

        // Status pembayaran baru: "refunded"
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE payments MODIFY status ENUM('pending','paid','failed','expired','refunded') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::table('payments')->where('status', 'refunded')->update(['status' => 'paid']);
            DB::statement("ALTER TABLE payments MODIFY status ENUM('pending','paid','failed','expired') NOT NULL DEFAULT 'pending'");
        }
        Schema::dropIfExists('refunds');
    }
};
