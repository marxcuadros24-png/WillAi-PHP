<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brigada extends Model
{
    protected $table = 'brigadas';

    protected $fillable = [
        'codigo',
        'nombre',
        'distrito',
        'lider',
        'telefono',
        'integrantes',
        'estado',
        'latitud',
        'longitud',
    ];

    protected function casts(): array
    {
        return [
            'latitud' => 'float',
            'longitud' => 'float',
            'integrantes' => 'integer',
        ];
    }

    public function incidentes(): HasMany
    {
        return $this->hasMany(Incidente::class, 'brigada_id');
    }
}
