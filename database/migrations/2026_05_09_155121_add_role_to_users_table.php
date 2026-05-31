<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void // Menambahkan strict return type ': void'
    {
        Schema::table('users', function (Blueprint $table) {
            // Default 'user', bisa diubah menjadi 'admin' nantinya
            $table->string('role')->default('user')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Instruksi mutlak untuk rollback
            $table->dropColumn('role');
        });
    }
};