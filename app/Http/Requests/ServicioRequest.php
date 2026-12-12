<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        $permiso = $this->isMethod('POST') ? 'servicios.crear' : 'servicios.editar';

        return $this->user()?->can($permiso) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('codigo')) {
            $this->merge([
                'codigo' => strtoupper(trim((string) $this->input('codigo'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('servicio')?->id;

        return [
            'codigo' => ['required', 'string', 'max:30', Rule::unique('servicios', 'codigo')->ignore($id)],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
            'categoria' => ['required', 'in:preventivo,correctivo,diagnostico,otro'],
            'precio_base' => ['required', 'numeric', 'min:0'],
            'minutos_estimados' => ['required', 'integer', 'min:5'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}

