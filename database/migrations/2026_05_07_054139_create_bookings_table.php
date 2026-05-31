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
            
            // Tanggal dan Guest
            $table->date('check_in')->index(); // Ditambahkan index untuk query cepat
            $table->date('check_out')->index(); // Ditambahkan index untuk query cepat
            $table->integer('guest_count');
            
            // Menggunakan decimal untuk presisi keuangan
            $table->decimal('total_price', 12, 2); 
            
            $table->text('note')->nullable();
            $table->string('snap_token')->nullable();
            
            // Status booking
            $table->enum('status', ['pending', 'success', 'confirmed', 'cancelled', 'expired'])
                  ->default('pending')
                  ->index(); // Index agar filter status di dashboard admin cepat
            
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