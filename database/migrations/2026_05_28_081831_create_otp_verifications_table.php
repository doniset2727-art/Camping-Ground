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
        // Membersihkan tabel jika "nyangkut"
        Schema::dropIfExists('otp_verifications');

        Schema::create('otp_verifications', function (Blueprint $table) {
            $table->id();
            
            $table->string('email');
            $table->string('otp_code', 6);
            
            // Kolom penanda untuk mencegah OTP digunakan lebih dari 1 kali
            $table->timestamp('used_at')->nullable(); 
            
            // FIX: Menambahkan ->nullable() agar lolos dari aturan Strict Mode MySQL
            $table->timestamp('expires_at')->nullable(); 
            $table->timestamps();

            // Composite index yang efisien (Left-Most Prefix Rule)
            $table->index(['email', 'otp_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_verifications');
    }
};