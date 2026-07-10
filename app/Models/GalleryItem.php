<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    // Daftarkan semua kolom form ke dalam array fillable
    protected $fillable = [
        'album',
        'type',
        'file_path',
        'caption',
    ];
}