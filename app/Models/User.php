<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Attributes that can be mass-assigned
    protected $fillable = ['name', 'email', 'password'];

    // Attributes hidden from arrays / JSON
    protected $hidden = ['password', 'remember_token'];

    // Attribute casting
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Laravel will automatically hash passwords
    ];
}