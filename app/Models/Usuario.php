<?php

namespace App\Models;

class Usuario extends User
{
    // Al heredar de User, ya toma la tabla 'usuarios' y la configuración del login.
    // También hereda la relación ventas() automáticamente.

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'rol',
        'password_updates',
    ];
}
