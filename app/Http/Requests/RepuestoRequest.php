<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RepuestoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $permiso = $this->isMethod('POST') ? 'repuestos.crear' : 'repuestos.editar';

        return $this->user()?->can($permiso) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('sku')) {
            $this->merge(['sku' => strtoupper(trim((string) $this->input('sku')))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('repuesto')?->id;

        $reglas = [
            'sku' => ['required', 'string', 'max:40', Rule::unique('repuestos', 'sku')->ignore($id)],
            'nombre' => ['required', 'string', 'max:180'],
            'marca' => ['nullable', 'string', 'max:80'],
            'categoria' => ['nullable', 'string', 'max:80'],
            'vehiculos_compatibles' => ['nullable', 'string', 'max:255'],
            'unidad' => ['required', 'string', 'max:20'],
            'ubicacion' => ['nullable', 'string', 'max:80'],
            'precio_costo' => ['required', 'numeric', 'min:0'],
            'precio_venta' => ['required', 'numeric', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'activo' => ['sometimes', 'boolean'],
        ];

        if ($this->isMethod('POST')) {
            $reglas['stock_actual'] = ['nullable', 'integer', 'min:0'];
        }

        return $reglas;
    }
}

