<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReporteCiudadano extends Model
{
    protected $table = 'reportes_ciudadanos';

    protected $fillable = [
        'usuario_id',
        'incidente_id',
        'nombre_reportante',
        'telefono',
        'distrito',
        'descripcion',
        'latitud',
        'longitud',
        'evidencia_path',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'latitud' => 'float',
            'longitud' => 'float',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function incidente(): BelongsTo
    {
        return $this->belongsTo(Incidente::class, 'incidente_id');
    }
}
