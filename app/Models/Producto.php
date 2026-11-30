<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';
    protected $primaryKey = 'id';

    protected $fillable = [
        'artesano_id',
        'nombre',
        'descripcion',
        'precio',
        'categoria',
        'stock',
        'imagen',
    ];

    // Relación: Un producto pertenece a un artesano
    public function artesano()
    {
        return $this->belongsTo(Artesano::class, 'artesano_id');
    }

    // Relación: Un producto se vende en muchas ventas (NUEVO - Conforme al diagrama)
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'producto_id');
    }
}
