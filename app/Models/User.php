<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\shift;
use App\Models\user_types;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $fillable =
    [
        'name',
        'email',
        'password',
        'UserType',
        'job_title',
        'Active',
    ];
    
    public function shifts()
    {

        return $this->belongsToMany(Shift::class, 'user_shifts', 'user_id', 'shift_id')
        ->withPivot('from_date', 'to_date') 
        ->withTimestamps();
    }
    
    public function usertype() {
        return $this->belongsTo(user_types::class , 'UserType');
    }


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
