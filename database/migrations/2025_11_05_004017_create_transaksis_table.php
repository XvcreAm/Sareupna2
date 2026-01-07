<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id('transaksi_id');
            $table->foreignId('user_id')->constrained('penggunas')->onDelete('cascade');
            $table->decimal('total_harga', 10, 2);
            $table->string('status_pembayaran', 50)->default('pending');
            $table->string('metode_pembayaran', 50)->nullable();
            $table->timestamp('tanggal_transaksi')->useCurrent();
            $table->timestamps();
        });
    }

    

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
