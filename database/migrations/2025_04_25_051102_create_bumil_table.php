<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bumil', function (Blueprint $table) {
            $table->id();

            $table->string('penduduk_nik', 16);
            $table->foreign('penduduk_nik')->references('nik')->on('penduduk')->onDelete('cascade');

            $table->integer('usia_kehamilan');
            $table->integer('TUF')->nullable();
            $table->integer('jumlah_anak_kandung');
            $table->date('tgl_lahir_ank_terakhir');
            $table->integer('tinggi_badan');
            $table->decimal('berat_badan_sebelum_hamil', 5, 2);
            $table->decimal('berat_badan_saat_ini', 5, 2);
            $table->decimal('indeks_massa_tubuh', 5, 2);
            $table->decimal('kadar_hemoglobin', 5, 2);
            $table->decimal('LILA', 5, 2);

            $table->text('riwayat_penyakit')->nullable();
            $table->string('sudah_dapat_info_kontrasepsi')->nullable();
            $table->json('metode_kontrasepsi_dipilih')->nullable();

            $table->string('menggunakan_alat_kontrasepsi')->nullable();
            $table->string('meerokok_terpapar')->nullable();
            $table->string('sumber_air_minum')->nullable();
            $table->string('fasilitas_BAB')->nullable();

            $table->decimal('longitude', 10, 7);
            $table->decimal('latitude', 10, 7);

            $table->string('mendapatkan_tablet_tambah_darah')->nullable();
            $table->string('meminum_table_tambah_darah')->nullable();
            $table->string('penyuluhan_KIE')->nullable();
            $table->string('fasilitas_layanan_rujukan')->nullable();
            $table->string('fasilitas_bantuan_sosial')->nullable();

            $table->string('stunting'); // misal "Ya" atau "Tidak"

            $table->string('niktpk', 16);

            $table->decimal('taksiran_berat_janin', 8, 2)->nullable();
            $table->string('taksiran_berat_janin_diukur')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bumil');
    }
};
