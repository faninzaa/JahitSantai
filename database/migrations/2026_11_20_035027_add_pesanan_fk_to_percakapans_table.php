<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('percakapans', function (Blueprint $table) {
            $table->foreign('pesanan_id')
                ->references('id')->on('pesanan')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('percakapans', function (Blueprint $table) {
            $table->dropForeign(['pesanan_id']);
        });
    }
};
