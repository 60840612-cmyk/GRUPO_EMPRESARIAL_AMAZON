<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehiculoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $permiso = $this->isMethod('POST') ? 'vehiculos.crear' : 'vehiculos.editar';

        return $this->user()?->can($permiso) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('placa')) {
            $this->merge([
                'placa' => strtoupper(trim((string) $this->input('placa'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('vehiculo')?->id;

        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'placa' => ['required', 'string', 'max:20', Rule::unique('vehiculos', 'placa')->ignore($id)],
            'marca' => ['required', 'string', 'max:80'],
            'modelo' => ['required', 'string', 'max:80'],
            'anio' => ['nullable', 'integer', 'min:1950', 'max:'.((int) date('Y') + 1)],
            'vin' => ['nullable', 'string', 'max:50', Rule::unique('vehiculos', 'vin')->ignore($id)],
            'numero_motor' => ['nullable', 'string', 'max:60'],
            'color' => ['nullable', 'string', 'max:40'],
            'tipo_combustible' => ['nullable', 'string', 'max:30'],
            'kilometraje_actual' => ['required', 'integer', 'min:0'],
            'observaciones' => ['nullable', 'string'],
        ];
    }
}

