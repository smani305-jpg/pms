<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingSlot extends Model
{
    protected $fillable = [
        'slot_number',
        'vehicle_type',
        'is_occupied',
    ];

    protected $casts = [
        'is_occupied' => 'boolean',
    ];
}
