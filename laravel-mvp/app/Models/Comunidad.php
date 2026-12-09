<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comunidad extends Model
{
    protected $table = 'comunidades';

    protected $fillable = [
        'nombre',
        'distrito',
        'latitud',
        'longitud',
        'poblacion_estimada',
        'altitud_msnm',
        'idioma_predominante',
        'en_riesgo',
    ];

    protected function casts(): array
    {
        return [
            'latitud' => 'float',
            'longitud' => 'float',
            'en_riesgo' => 'boolean',
        ];
    }

    public function incidentes(): HasMany
    {
        return $this->hasMany(Incidente::class, 'comunidad_id');
    }

    public function alertas(): HasMany
    {
        return $this->hasMany(Alerta::class, 'comunidad_id');
    }
}
