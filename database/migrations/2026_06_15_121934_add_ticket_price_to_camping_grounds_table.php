<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('camping_grounds', function (Blueprint $table) {
            // Menambah kolom tiket setelah kolom harga lahan, default 0
            $table->decimal('ticket_price', 12, 2)->default(0)->after('price_per_night');
        });
    }

    public function down(): void
    {
        Schema::table('camping_grounds', function (Blueprint $table) {
            $table->dropColumn('ticket_price');
        });
    }
};