<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
    ];
    
    // Sobrescribir el método para que no haga hash
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = $value; // Guarda texto plano
    }
}