<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarPerfilRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function editar(Request $request): View
    {
        return view('perfil.edit', ['usuario' => $request->user()]);
    }

    public function actualizar(ActualizarPerfilRequest $request): RedirectResponse
    {
        $usuario = $request->user();

        $datos = [
            'nombre' => $request->validated('nombre'),
            'telefono' => $request->validated('telefono'),
        ];

        if ($request->filled('contrasena')) {
            $datos['contrasena'] = $request->validated('contrasena');
        }

        $usuario->update($datos);

        return redirect()
            ->route('perfil.editar')
            ->with('exito', 'Tu perfil se actualizó correctamente.');
    }
}

