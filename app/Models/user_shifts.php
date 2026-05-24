<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\shift;

class user_shifts extends Model
{
    protected $fillable =
    [
        'user_id',
        'shift_id',
        'from_date',
        'to_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function shift()
    {
        return $this->belongsTo(shift::class, 'shift_id');
    }
}
