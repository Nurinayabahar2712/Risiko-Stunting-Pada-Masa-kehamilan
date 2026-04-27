<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'type',       // berita/video/foto
        'title',
        'content',
        'image',
        'videoUrl',
        'description',
        'caption',
        'external_link',
    ];
}
