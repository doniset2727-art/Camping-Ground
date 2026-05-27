<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // 1. Mengubah ENUM status untuk menambah 'checked_in'
            $table->enum('status', ['pending', 'success', 'confirmed', 'cancelled', 'checked_in'])
                ->default('pending')
                ->change();

            // 2. Menambah kolom waktu kedatangan (ditaruh setelah status)
            $table->timestamp('check_in_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('check_in_at');
            // Balikkan enum ke awal jika diperlukan
        });
    }
};
