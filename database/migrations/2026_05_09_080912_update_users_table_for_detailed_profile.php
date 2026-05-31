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
        // Namespace Blueprint dirapikan
        Schema::table('users', function (Blueprint $table) {
            // Ditempatkan setelah kolom 'name' bawaan Laravel agar struktur tetap rapi
            $table->string('first_name')->after('name')->nullable();
            $table->string('last_name')->after('first_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Instruksi rollback yang wajib ada
            $table->dropColumn(['first_name', 'last_name']);
        });
    }
};