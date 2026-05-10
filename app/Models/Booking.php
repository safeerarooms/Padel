<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'user_id',
        'court_name',
        'court_image',
        'booking_date',
        'time_slot',
        'payment_method',
        'total_price',
        'status',
    ];
}