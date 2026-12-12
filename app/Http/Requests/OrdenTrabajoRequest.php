<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrdenTrabajoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('ordenes_trabajo.crear') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'vehiculo_id' => ['required', 'exists:vehiculos,id'],
            'kilometraje_ingreso' => ['required', 'integer', 'min:0'],
            'fecha_ingreso' => ['required', 'date'],
            'fecha_salida_estimada' => ['nullable', 'date', 'after_or_equal:fecha_ingreso'],
            'motivo_ingreso' => ['nullable', 'string'],
            'diagnostico' => ['nullable', 'string'],
            'observaciones' => ['nullable', 'string'],
            'tecnicos_ids' => ['nullable', 'array'],
            'tecnicos_ids.*' => ['exists:tecnicos,id'],
            'servicios' => ['nullable', 'array'],
            'servicios.*.servicio_id' => ['required', 'exists:servicios,id'],
            'servicios.*.cantidad' => ['required', 'integer', 'min:1'],
            'servicios.*.precio_unitario' => ['nullable', 'numeric', 'min:0'],
            'repuestos' => ['nullable', 'array'],
            'repuestos.*.repuesto_id' => ['required', 'exists:repuestos,id'],
            'repuestos.*.cantidad' => ['required', 'integer', 'min:1'],
            'repuestos.*.precio_unitario' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}

