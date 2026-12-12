<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HerramientaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $permiso = $this->isMethod('POST') ? 'herramientas.crear' : 'herramientas.editar';

        return $this->user()?->can($permiso) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('codigo')) {
            $this->merge(['codigo' => strtoupper(trim((string) $this->input('codigo')))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('herramienta')?->id;

        return [
            'codigo' => ['required', 'string', 'max:30', Rule::unique('herramientas', 'codigo')->ignore($id)],
            'nombre' => ['required', 'string', 'max:150'],
            'marca' => ['nullable', 'string', 'max:80'],
            'numero_serie' => ['nullable', 'string', 'max:80'],
            'categoria' => ['nullable', 'string', 'max:80'],
            'ubicacion' => ['nullable', 'string', 'max:100'],
            'estado' => ['required', 'in:disponible,asignada,mantenimiento,danada,baja'],
            'observaciones' => ['nullable', 'string'],
        ];
    }
}

