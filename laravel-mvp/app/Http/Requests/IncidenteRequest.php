<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IncidenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:180'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'distrito' => ['required', 'string', 'max:100'],
            'comunidad_id' => ['nullable', 'exists:comunidades,id'],
            'brigada_id' => ['nullable', 'exists:brigadas,id'],
            'latitud' => ['required', 'numeric', 'between:-18.5,-0.01'],
            'longitud' => ['required', 'numeric', 'between:-81.5,-68.5'],
            'severidad' => ['required', 'in:bajo,moderado,alto,critico'],
            'estado' => ['required', 'in:activo,en_control,controlado,extinguido'],
            'area_afectada_ha' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'origen' => ['required', 'in:satelital,ciudadano,mixto'],
        ];
    }
}
