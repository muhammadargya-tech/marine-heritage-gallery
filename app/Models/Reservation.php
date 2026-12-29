<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'code',
        'name',
        'email',
        'phone',
        'visit_date',
        'visit_time',
        'group_size',
        'notes',
        'status',
        'confirmation_token',
        'confirmed_at',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'confirmed_at' => 'datetime',
    ];
}
