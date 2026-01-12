<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'username', // Harus ada
        'email',
        'password',
        'role',     // Harus ada
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}