<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voice extends Model
{
    protected $fillable = [
        'photo',
        'caption',
        'tagline',
        'tag_kategori',
        'likes_count',
        'reposts_count',
        'tag_location',
        'user_id', // 🔥 IMPORTANT FIX
    ];

    public $timestamps = false; // keep this ONLY if no timestamps in DB
}