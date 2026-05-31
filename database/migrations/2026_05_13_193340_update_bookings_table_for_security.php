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
            // 1. Mempertahankan 'expired' agar data lama tidak error, dan menambah 'checked_in'
            $table->enum('status', ['pending', 'success', 'confirmed', 'cancelled', 'expired', 'checked_in'])
                ->default('pending')
                ->change();

            // 2. Menambah kolom waktu kedatangan dengan indexing jika dibutuhkan untuk report
            $table->timestamp('check_in_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('check_in_at');
            
            // 3. Rollback mutlak: kembalikan enum ke state asalnya
            $table->enum('status', ['pending', 'success', 'confirmed', 'cancelled', 'expired'])
                ->default('pending')
                ->change();
        });
    }
};