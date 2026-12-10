<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    //
    protected $table = 'articulos';

    protected $fillable = [
        'nombre', 
        'marca', 
        'categoria', 
        'precio', 
        'stock'
    ];

    protected $casts = [
        'nombre' => 'string',
        'marca' => 'string',
        'categoria' => 'string',
        'precio' => 'decimal:2',
        'stock' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
}
