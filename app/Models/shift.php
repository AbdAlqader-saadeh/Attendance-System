<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class shift extends Model
{
    
    protected $fillable =
    [
        'id',
        'start_time',
        'end_time',
    ];

    public function user()
    {
        return $this->belongsToMany(User::class, 'user_shifts', 'shift_id', 'user_id');
    }
}
