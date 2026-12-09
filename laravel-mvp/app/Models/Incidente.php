<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Incidente extends Model
{
    protected $table = 'incidentes';

    protected $fillable = [
        'codigo',
        'titulo',
        'descripcion',
        'distrito',
        'comunidad_id',
        'brigada_id',
        'usuario_id',
        'latitud',
        'longitud',
        'severidad',
        'estado',
        'area_afectada_ha',
        'origen',
        'detectado_en',
    ];

    protected function casts(): array
    {
        return [
            'latitud' => 'float',
            'longitud' => 'float',
            'area_afectada_ha' => 'float',
            'detectado_en' => 'datetime',
        ];
    }

    public function comunidad(): BelongsTo
    {
        return $this->belongsTo(Comunidad::class, 'comunidad_id');
    }

    public function brigada(): BelongsTo
    {
        return $this->belongsTo(Brigada::class, 'brigada_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function reportes(): HasMany
    {
        return $this->hasMany(ReporteCiudadano::class, 'incidente_id');
    }

    public function alertas(): HasMany
    {
        return $this->hasMany(Alerta::class, 'incidente_id');
    }

    public function predicciones(): HasMany
    {
        return $this->hasMany(Prediccion::class, 'incidente_id');
    }
}
