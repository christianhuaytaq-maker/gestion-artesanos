<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';
    protected $primaryKey = 'id';

    protected $fillable = [
        'producto_id',
        'user_id',
        'dni_cliente',
        'cantidad',
        'total'
    ];

    // Relación: Una venta pertenece a un producto (N:1)
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    // Relación: Una venta pertenece a un usuario (N:1)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
