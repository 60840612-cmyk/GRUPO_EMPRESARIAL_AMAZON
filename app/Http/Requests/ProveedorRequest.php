<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        $permiso = $this->isMethod('POST') ? 'proveedores.crear' : 'proveedores.editar';

        return $this->user()?->can($permiso) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('proveedor')?->id;

        return [
            'ruc' => ['required', 'string', 'size:11', Rule::unique('proveedores', 'ruc')->ignore($id)],
            'razon_social' => ['required', 'string', 'max:180'],
            'nombre_contacto' => ['nullable', 'string', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'correo' => ['nullable', 'email', 'max:120'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}

