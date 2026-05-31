<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('camping_grounds', function (Blueprint $table) {
            // Default true agar data lama tetap muncul, tapi admin bisa mematikan jika perlu
            $table->boolean('is_active')->default(true); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('camping_grounds', function (Blueprint $table) {
            //
        });
    }
};
