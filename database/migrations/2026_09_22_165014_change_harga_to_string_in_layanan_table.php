<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('layanan', function (Blueprint $table) {
        $table->string('harga')->change();
    });
}

public function down()
{
    Schema::table('layanan', function (Blueprint $table) {
        $table->decimal('harga', 10, 2)->change();
    });
}
};
