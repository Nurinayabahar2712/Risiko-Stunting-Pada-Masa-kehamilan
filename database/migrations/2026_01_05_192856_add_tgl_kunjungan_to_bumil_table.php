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
        Schema::table('bumil', function (Blueprint $table) {
            // Kita tambahkan kolom date, boleh kosong (nullable) agar data lama aman
            // Kita taruh posisinya setelah kolom penduduk_nik biar rapi
            $table->date('tgl_kunjungan')->nullable()->after('penduduk_nik');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bumil', function (Blueprint $table) {
            // Perintah untuk menghapus kolom jika migrasi di-rollback
            $table->dropColumn('tgl_kunjungan');
        });
    }
};