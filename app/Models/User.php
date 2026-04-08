<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    public function sales()
{
    return $this->hasMany(Sale::class);
}

    use Notifiable;

    // Kolom ini harus MATCH persis dengan yang ada di phpMyAdmin Anda
    protected $fillable = [
    'name', // Pastikan ini 'name', bukan 'username'
    'email',
    'password',
    'role',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
