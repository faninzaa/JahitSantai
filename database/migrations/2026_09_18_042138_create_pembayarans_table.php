<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->enum('jenis', ['dp', 'pelunasan']);
            $table->string('order_id')->unique();
            $table->string('snap_token')->nullable();
            $table->decimal('jumlah', 12, 2);
            $table->string('metode')->nullable();
            $table->enum('status', ['pending', 'berhasil', 'gagal', 'kadaluarsa'])->default('pending');
            $table->foreignId('dikonfirmasi_oleh')->nullable()->constrained('users');
            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
