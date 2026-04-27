<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('catin', function (Blueprint $table) {
            $table->id();

            $table->string('nik_catin1', 16);
            $table->string('nik_catin2', 16);
            $table->foreign('nik_catin1')->references('nik')->on('penduduk')->onDelete('cascade');
            $table->foreign('nik_catin2')->references('nik')->on('penduduk')->onDelete('cascade');

            $table->date('tanggal_kunjungan')->nullable(); // baru
            $table->date('tanggal_pernikahan');
            $table->date('tanggal_pemeriksaan')->nullable(); // baru
            $table->string('tempat_pemeriksaan')->nullable(); // baru

            $table->integer('tinggi_badan');
            $table->integer('berat_badan');
            $table->decimal('indeks_massa_tubuh', 5, 2);

            $table->enum('pemeriksaan_hb', ['Ya', 'Tidak'])->nullable(); // baru
            $table->integer('kadar_hemoglobin')->nullable();

            $table->integer('LILA');

            $table->string('menggunakan_alat_kontrasepsi')->nullable();
            $table->string('catin_wanita_merokok_terpapar')->nullable();
            $table->string('catin_pria_merokok_terpapar')->nullable();
            $table->string('sumber_air_minum')->nullable();
            $table->string('fasilitas_BAB')->nullable();

            $table->decimal('longitude', 10, 7);
            $table->decimal('latitude', 10, 7);

            $table->string('mendapatkan_tablet_tambah_darah')->nullable();
            $table->string('meminum_tablet_tambah_darah')->nullable();
            $table->string('suplemen_makanan')->nullable(); // baru

            $table->string('penyuluhan_KIE')->nullable();
            $table->string('fasilitas_layanan_rujukan')->nullable();
            $table->string('fasilitas_bantuan_sosial')->nullable();

            $table->string('niktpk');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('catin');
    }
};
