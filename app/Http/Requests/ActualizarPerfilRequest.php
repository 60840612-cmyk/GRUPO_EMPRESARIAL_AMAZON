<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ActualizarPerfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'contrasena_actual' => ['nullable', 'required_with:contrasena', 'current_password'],
            'contrasena' => ['nullable', Password::min(8)],
            'confirmar_contrasena' => ['nullable', 'required_with:contrasena', 'same:contrasena'],
        ];
    }
}

