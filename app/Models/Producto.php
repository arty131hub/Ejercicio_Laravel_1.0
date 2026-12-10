<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'seccion',
        'precio',
        'stock',
        'fecha_caducidad',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'stock' => 'integer',
            'fecha_caducidad' => 'date:Y-m-d',
        ];
    }
}
