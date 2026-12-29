<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomBooking extends Model
{
    protected $fillable = [
        'code',
        'name',
        'email',
        'phone',
        'institution',
        'booking_date',
        'start_time',
        'end_time',
        'participants',
        'purpose',
        'status',
        'confirmation_token',
        'confirmed_at',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'confirmed_at' => 'datetime',
    ];
}
