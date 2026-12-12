<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovimientoInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('inventario.mover') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'repuesto_id' => ['required', 'exists:repuestos,id'],
            'tipo' => ['required', 'in:entrada,salida,ajuste'],
            'motivo' => ['required', 'string', 'max:50'],
            'cantidad' => ['required', 'integer', 'min:0'],
            'costo_unitario' => ['nullable', 'numeric', 'min:0'],
            'proveedor_id' => ['nullable', 'exists:proveedores,id'],
            'orden_trabajo_id' => ['nullable', 'exists:ordenes_trabajo,id'],
            'documento_referencia' => ['nullable', 'string', 'max:80'],
            'observaciones' => ['nullable', 'string'],
        ];
    }
}

