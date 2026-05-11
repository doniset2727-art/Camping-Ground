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
            $table->string('invoice_number')->unique(); // TARUH DI SINI
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('camping_ground_id')->constrained('camping_grounds')->onDelete('cascade');
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('guest_count'); // Pastikan ini juga ada
            $table->integer('total_price');
            $table->text('note')->nullable(); // Dan ini
            $table->string('snap_token')->nullable();
            $table->enum('status', ['pending', 'success', 'confirmed', 'cancelled', 'expired'])->default('pending');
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
