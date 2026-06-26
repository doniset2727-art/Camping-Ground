<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('price'); // Harga sewa per malam atau per periode (sesuaikan dengan kebijakan bisnis)
            $table->integer('stock'); // Total fisik barang yang dimiliki Skyline Grounds
            $table->string('image')->nullable(); 
            $table->boolean('is_active')->default(true); // Untuk menonaktifkan alat jika sedang rusak/dicuci
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};