<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewsTable extends Migration
{
    public function up()
    {
    Schema::create('news', function (Blueprint $table) {
        $table->id();
        $table->string('type'); // berita, video, foto
        $table->string('title')->nullable();
        $table->text('content')->nullable();
        $table->string('image')->nullable();
        $table->string('videoUrl')->nullable();
        $table->string('description')->nullable();
        $table->string('caption')->nullable();
        $table->timestamps();
    });
    }

    public function down()
    {
        Schema::dropIfExists('news');
    }
}
