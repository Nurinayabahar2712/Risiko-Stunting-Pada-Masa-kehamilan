<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('baduta', function (Blueprint $table) {
            $table->id();

            $table->string('penduduk_nik', 16);
            $table->string('penduduk_ibu_nik', 16);

            // Foreign keys ke tabel penduduk
            $table->foreign('penduduk_nik')->references('nik')->on('penduduk')->onDelete('cascade');
            $table->foreign('penduduk_ibu_nik')->references('nik')->on('penduduk')->onDelete('cascade');

            $table->integer('jumlah_anak_kandung');
            $table->date('tanggal_lahir_anak_terakhir');

            // Berat dan tinggi badan sebagai decimal untuk menyimpan desimal
            $table->decimal('berat_badan', 5, 2);
            $table->decimal('tinggi_badan', 5, 2);

            $table->integer('urutan_anak');
            $table->integer('umur_kehamilan_saat_lahir');

            $table->text('menggunakan_alat_kontrasepsi')->nullable();
            $table->text('sumber_air_minum')->nullable();
            $table->text('fasilitas_BAB')->nullable();
            $table->text('asi_eksklusif')->nullable();
            $table->text('imunisasi_hepatitis_B')->nullable();

            // Kolom imunisasi lengkap
            $table->text('imunisasi_bcg')->nullable();
            $table->text('imunisasi_polio_tetes_1')->nullable();
            $table->text('imunisasi_dpt_hb_hib_1')->nullable();
            $table->text('imunisasi_polio_tetes_2')->nullable();
            $table->text('imunisasi_rota_virus_1')->nullable();
            $table->text('imunisasi_pcv_1')->nullable();
            $table->text('imunisasi_dpt_hb_hib_2')->nullable();
            $table->text('imunisasi_polio_tetes_3')->nullable();
            $table->text('imunisasi_rota_virus_2')->nullable();
            $table->text('imunisasi_pcv_2')->nullable();
            $table->text('imunisasi_dpt_hb_hib_3')->nullable();
            $table->text('imunisasi_polio_tetes_4')->nullable();
            $table->text('imunisasi_rota_virus_3')->nullable();
            $table->text('imunisasi_polio_suntik_ipv_1')->nullable();
            $table->text('imunisasi_campak_rubella_mr')->nullable();
            $table->text('imunisasi_polio_suntik_ipv_2')->nullable();
            $table->text('imunisasi_pcv_3')->nullable();

            $table->text('meerokok_terpapar')->nullable();

            // Memisahkan pengisian KKA menjadi dua kolom: status dan detail
            $table->string('mengisi_KKA_status')->nullable(); // Ya / Tidak
            $table->string('mengisi_KKA_detail')->nullable(); // Sesuai usia / Tidak sesuai usia (jika Ya)

            $table->decimal('longitude', 10, 7);
            $table->decimal('latitude', 10, 7);

            $table->text('kehadiran_posyandu')->nullable();
            $table->text('penyuluhan_KIE')->nullable();
            $table->text('fasilitas_bantuan_sosial')->nullable();

            $table->text('stunting');
            $table->text('metode_kb');

            $table->string('niktpk');
            $table->string('noasuh');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('baduta');
    }
};
