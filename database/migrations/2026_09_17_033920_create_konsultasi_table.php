<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('konsultasi', function (Blueprint $table) {
            $table->foreignId('pesanan_id')->nullable()->change();
            $table->foreignId('pelanggan_id')->after('id')
                ->constrained('users')->cascadeOnDelete();     
            $table->string('lampiran')->nullable()->after('isi_pesan');
            $table->timestamp('dibaca_at')->nullable()->after('lampiran');
            $table->dropColumn('waktu');                           
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};