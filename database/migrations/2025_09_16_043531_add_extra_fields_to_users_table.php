<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('jenis_kelamin')->nullable();
        $table->integer('usia')->nullable();
        $table->string('pengalaman_mengemudi')->nullable();
        $table->integer('jumlah_kecelakaan')->default(0);
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['jenis_kelamin', 'usia', 'pengalaman_mengemudi', 'jumlah_kecelakaan']);
    });
}
};
