<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('layanan_k_b_s', function (Blueprint $table) {
            $table->id();
            $table->string('nik'); // NIK pengguna
            $table->string('nama');
            $table->string('alamat');
            $table->string('jenis_kelamin');
            $table->string('no_hp');
            $table->string('metode_kb'); // Metode KB yang dipilih (Pil KB, Suntik KB, dll)
            $table->timestamps();

            // Relasi ke tabel penduduk
            $table->string('penduduk_nik', 16); // Menyimpan NIK sebagai foreign key
            $table->foreign('penduduk_nik') // Membuat foreign key pada kolom 'penduduk_nik'
                  ->references('nik') // Referensi ke kolom 'nik' pada tabel penduduk
                  ->on('penduduk') // Menghubungkan dengan tabel penduduk
                  ->onDelete('cascade'); // Jika data penduduk dihapus, data layanan KB juga dihapus
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan_k_b_s');
    }
};
