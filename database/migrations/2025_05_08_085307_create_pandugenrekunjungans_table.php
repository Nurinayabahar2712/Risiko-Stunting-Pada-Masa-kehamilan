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
        Schema::create('pandugenre_kunjungans', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16);
            $table->foreign('nik')->references('nik')->on('penduduk')->onDelete('cascade');
            $table->date('tanggal_kunjungan');
            $table->float('berat_badan');
            // $table->float('tinggi_badan');
            
            // Kolom baru sesuai form terbaru
            $table->float('panjang_badan')->nullable();
            $table->float('lingkar_kepala')->nullable();
            $table->float('lingkar_lengan')->nullable();

            // Hilangkan kolom terapi_gizi, terapi_psikososial, kunjungan_rumah
            // Jika tetap ingin dipakai, bisa ditambahkan kembali sebagai nullable string

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pandugenre_kunjungans');
    }
};
