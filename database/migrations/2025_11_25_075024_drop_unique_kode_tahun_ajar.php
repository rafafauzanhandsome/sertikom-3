<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('tahun_ajars', function (Blueprint $table) {
            $table->dropUnique(['kode_tahun_ajar']);
        });
    }

    public function down()
    {
        Schema::table('tahun_ajars', function (Blueprint $table) {
            $table->unique('kode_tahun_ajar');
        });
    }

};
