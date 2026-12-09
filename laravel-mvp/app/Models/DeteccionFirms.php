<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeteccionFirms extends Model
{
    protected $table = 'detecciones_firms';

    protected $fillable = [
        'satelite',
        'latitud',
        'longitud',
        'frp',
        'brillo',
        'confianza',
        'fecha_adquisicion',
        'fuente',
    ];

    protected function casts(): array
    {
        return [
            'latitud' => 'float',
            'longitud' => 'float',
            'frp' => 'float',
            'brillo' => 'float',
            'fecha_adquisicion' => 'datetime',
        ];
    }
}
