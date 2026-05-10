<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    use HasFactory;

    // Ini kuncinya! Daftarkan kolom yang boleh diisi
    protected $fillable = [
        'name',
        'type',
        'price',
        'rating',
        'description',
        'image_class',
        'grid_class'
    ];
}