<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable =
    [
        'user_id',
        'shift_id',
        'in_datetime',
        'out_datetime',
    ];
}
