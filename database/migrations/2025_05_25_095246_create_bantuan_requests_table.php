<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBantuanRequestsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
       Schema::create('bantuan_requests', function (Blueprint $table) {
            $table->id();
            $table->string('user_nik', 20)->nullable(); // ganti tpk_nik jadi user_nik atau tambah kolom ini
            $table->text('deskripsi');
            $table->enum('status', ['pending', 'diproses', 'selesai'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('bantuan_requests');
    }
}
