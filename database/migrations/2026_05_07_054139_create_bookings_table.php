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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            
            // Relasi ke User & Camping Ground
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('camping_ground_id')->constrained('camping_grounds')->onDelete('cascade');
            
            // Tanggal dan Kuota (HIBRIDA)
            $table->dateTime('check_in')->index(); 
            $table->dateTime('check_out')->index(); 
            $table->integer('slot_count')->default(1)->comment('Jumlah lahan/tenda yang disewa');
            $table->integer('guest_count')->comment('Jumlah orang (untuk tiket masuk)'); 
            
            // Keuangan & Pembayaran
            $table->decimal('total_price', 12, 2); 
            $table->string('payment_type')->nullable()->comment('Contoh: bank_transfer, gopay, dll');
            $table->string('payment_method')->nullable()->comment('Contoh: bca, bri, gopay');
            
            $table->text('note')->nullable();
            $table->string('snap_token')->nullable();
            
            // Status booking
            $table->enum('status', [
                'pending', 
                'success', 
                'settlement', 
                'checked_in', 
                'cancelled', 
                'expired'
            ])->default('pending')->index(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};