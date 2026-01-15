<?php

namespace App\Models\productos_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Productos extends Model
{

    protected $table = 'productos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'producto',
        'descripcion',
        'estado'
    ];
    protected $casts = [
        'estado' => 'string',
        'descripcion' => 'string',
        'producto' => 'string'
    ];
    protected $visible = [
        'id',
        'producto',
        'descripcion',
        'categorias'
    ];

    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }

    public function categorias()
    {
        return $this->belongsToMany(
            Categorias::class,
            'categorias_productos',
            'producto_id',         
            'categoria_id'
        );
    }



    /** @use HasFactory<\Database\Factories\ProductosFactory> */
    use HasFactory;
}
