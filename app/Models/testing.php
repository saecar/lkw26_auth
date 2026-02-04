<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class testing extends Model
{
    protected $fillable = [
        'judul',
        'penulis',
        'kategori',
        'konten'
    ];
}
