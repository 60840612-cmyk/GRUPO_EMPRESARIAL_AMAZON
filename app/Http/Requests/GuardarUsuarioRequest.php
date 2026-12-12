<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class GuardarUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('usuarios.crear') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'string', 'email', 'max:255', 'unique:usuarios,correo'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'contrasena' => ['required', Password::min(8)],
            'confirmar_contrasena' => ['required', 'same:contrasena'],
            'rol' => ['required', 'string', 'exists:roles,name'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}

