<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alerta extends Model
{
    protected $table = 'alertas';

    protected $fillable = [
        'incidente_id',
        'comunidad_id',
        'usuario_id',
        'titulo',
        'mensaje',
        'mensaje_quechua',
        'nivel',
        'estado',
        'emitida_en',
    ];

    protected function casts(): array
    {
        return [
            'emitida_en' => 'datetime',
        ];
    }

    public function incidente(): BelongsTo
    {
        return $this->belongsTo(Incidente::class, 'incidente_id');
    }

    public function comunidad(): BelongsTo
    {
        return $this->belongsTo(Comunidad::class, 'comunidad_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
