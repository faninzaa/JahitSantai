<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $t) {
            if (!Schema::hasColumn('pesanan', 'kain_dikirim_at')) {
                $t->timestamp('kain_dikirim_at')->nullable();
            }
            if (!Schema::hasColumn('pesanan', 'sampel_dikirim_at')) {
                $t->timestamp('sampel_dikirim_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $t) {
            $t->dropColumn(['kain_dikirim_at', 'sampel_dikirim_at']);
        });
    }
};
