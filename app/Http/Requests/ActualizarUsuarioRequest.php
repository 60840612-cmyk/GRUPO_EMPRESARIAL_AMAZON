<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ActualizarUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('usuarios.editar') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $usuarioId = $this->route('usuario')?->id;

        return [
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'string', 'email', 'max:255', Rule::unique('usuarios', 'correo')->ignore($usuarioId)],
            'telefono' => ['nullable', 'string', 'max:30'],
            'contrasena' => ['nullable', Password::min(8)],
            'confirmar_contrasena' => ['nullable', 'required_with:contrasena', 'same:contrasena'],
            'rol' => ['required', 'string', 'exists:roles,name'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}

