<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_equipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('equipment_id')->constrained('equipments')->onDelete('cascade');
            
            $table->integer('quantity'); // Berapa banyak alat ini disewa di pesanan ini
            
            // Praktik Terbaik: Simpan harga per unit saat transaksi terjadi.
            // Jika tahun depan harga tenda naik, data riwayat invoice lama tidak akan ikut berubah/rusak.
            $table->integer('price_per_unit'); 
            $table->integer('subtotal'); // quantity * price_per_unit
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_equipments');
    }
};