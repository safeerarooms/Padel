<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan input ke kolom-kolom berikut
    protected $fillable = [
        'user_id', 
        'comment', 
        'rating'
    ];

    // Definisikan relasi ke User agar Feedback::with('user') bisa jalan
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}