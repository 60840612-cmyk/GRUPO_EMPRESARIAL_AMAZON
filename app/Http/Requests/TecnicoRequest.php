<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TecnicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $permiso = $this->isMethod('POST') ? 'tecnicos.crear' : 'tecnicos.editar';

        return $this->user()?->can($permiso) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('tecnico')?->id;

        return [
            'usuario_id' => ['nullable', 'exists:usuarios,id', Rule::unique('tecnicos', 'usuario_id')->ignore($id)],
            'dni' => ['required', 'string', 'max:15', Rule::unique('tecnicos', 'dni')->ignore($id)],
            'nombre_completo' => ['required', 'string', 'max:150'],
            'especialidad' => ['nullable', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'correo' => ['nullable', 'email', 'max:120'],
            'fecha_ingreso' => ['nullable', 'date'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}

