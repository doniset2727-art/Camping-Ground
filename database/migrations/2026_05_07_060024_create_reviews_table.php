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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke User & Tempat Camping
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('camping_ground_id')->constrained()->onDelete('cascade');
            
            // FIX SEALUR: Integrasikan langsung kolom booking_id sebagai pengunci Anti-Spam Invoice
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            
            // Menggunakan unsignedTinyInteger karena rating 1-5 cukup kecil.
            $table->unsignedTinyInteger('rating')->comment('Rating 1-5'); 
            
            $table->text('comment');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};