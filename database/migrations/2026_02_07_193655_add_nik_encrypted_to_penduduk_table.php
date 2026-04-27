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
        Schema::table('penduduk', function (Blueprint $table) {
            $table->text('nik_encrypted')->nullable()->after('nik');
        });
    }

    public function down()
    {
        Schema::table('penduduk', function (Blueprint $table) {
            $table->dropColumn('nik_encrypted');
        });
    }

};
