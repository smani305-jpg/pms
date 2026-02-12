<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Parking extends Model
{
    protected $table = 'parking';
protected $fillable = [
        'vehicle_type',
        'vehicle_number',
        'slot_number',
        'entry_time',
        'exit_time',
        'total_hours',
        'fee',
        'user_id',
    ];
    public $timestamps = false;
}
