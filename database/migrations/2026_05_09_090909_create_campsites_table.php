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
        Schema::create('campsites', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Kavling A (Tepi Sungai), Kavling B (Pinus)
            $table->string('slug')->unique();
            $table->string('category'); // Contoh: Standard, VIP, atau Glamour
            $table->integer('price_per_night');
            $table->integer('capacity'); // Berapa orang per tenda/slot
            $table->text('description'); // Penjelasan fasilitas (misal: include sarapan)
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campsites');
    }
};
