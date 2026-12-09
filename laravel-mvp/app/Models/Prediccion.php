<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prediccion extends Model
{
    protected $table = 'predicciones';

    protected $fillable = [
        'incidente_id',
        'usuario_id',
        'latitud',
        'longitud',
        'probabilidad_ocurrencia',
        'nivel_riesgo',
        'fwi',
        'ffmc',
        'isi',
        'temperatura_c',
        'humedad_pct',
        'viento_kmh',
        'dir_viento_grados',
        'area_estimada_ha',
        'geojson_propagacion',
        'fuente_motor',
        'metadatos',
    ];

    protected function casts(): array
    {
        return [
            'latitud' => 'float',
            'longitud' => 'float',
            'probabilidad_ocurrencia' => 'float',
            'fwi' => 'float',
            'ffmc' => 'float',
            'isi' => 'float',
            'temperatura_c' => 'float',
            'humedad_pct' => 'float',
            'viento_kmh' => 'float',
            'dir_viento_grados' => 'float',
            'area_estimada_ha' => 'float',
            'geojson_propagacion' => 'array',
            'metadatos' => 'array',
        ];
    }

    public function incidente(): BelongsTo
    {
        return $this->belongsTo(Incidente::class, 'incidente_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
