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
        Schema::table('ukuranatas', function (Blueprint $table) {
            $table->decimal('panjang_dada', 5, 1)->nullable()->after('lebar_dada');
            $table->dropColumn('lingkar_badan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ukuranatas', function (Blueprint $table) {
            //
        });
    }
};
