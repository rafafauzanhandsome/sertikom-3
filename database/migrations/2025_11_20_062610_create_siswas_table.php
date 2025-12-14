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
       Schema::create('siswas', function (Blueprint $table) {
    $table->id();
    $table->string('nisn')->unique();
    $table->string('nama_lengkap');
    $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
    $table->date('tanggal_lahir');
    $table->text('alamat');

    // Tambahkan ini dulu sebelum foreign key
    $table->unsignedBigInteger('jurusan_id');
    $table->unsignedBigInteger('kelas_id');
    $table->unsignedBigInteger('tahun_ajar_id');

    // Baru foreign key
    $table->foreign('jurusan_id')->references('id')->on('jurusans')->onDelete('cascade');
    $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade');
    $table->foreign('tahun_ajar_id')->references('id')->on('tahun_ajars')->onDelete('cascade');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
