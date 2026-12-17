<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** Campos que se pueden asignar masivamente (User::create([...])). */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /** Campos que nunca se devuelven al serializar el modelo. */
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
