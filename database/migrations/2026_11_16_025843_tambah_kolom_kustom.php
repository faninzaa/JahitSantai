<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->string('sumber_kain')->nullable();
            $table->string('metode_ukur')->nullable();
            $table->string('desain')->nullable();
            $table->string('catatan_warna')->nullable();
            $table->decimal('perkiraan_kain', 5, 2)->nullable();
            $table->decimal('meter_kain', 5, 2)->nullable();
            $table->unsignedInteger('harga_jasa')->nullable();
            $table->unsignedInteger('harga_kain')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn([
                'sumber_kain',
                'metode_ukur',
                'desain',
                'catatan_warna',
                'meter_kain',
                'harga_jasa',
                'harga_kain'
            ]);
        });
    }
};
