<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarUsuarioRequest;
use App\Http\Requests\GuardarUsuarioRequest;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));

        $usuarios = Usuario::with('roles')
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($sub) use ($busqueda) {
                    $sub->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('correo', 'like', "%{$busqueda}%")
                        ->orWhere('telefono', 'like', "%{$busqueda}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('usuarios.index', compact('usuarios', 'busqueda'));
    }

    public function crear(): View
    {
        $roles = Role::orderBy('name')->pluck('name');

        return view('usuarios.create', compact('roles'));
    }

    public function ver(Usuario $usuario): View
    {
        $usuario->load(['roles', 'permissions', 'tecnico']);

        return view('usuarios.show', compact('usuario'));
    }

    public function guardar(GuardarUsuarioRequest $request): RedirectResponse
    {
        $usuario = Usuario::create([
            'nombre' => $request->validated('nombre'),
            'correo' => $request->validated('correo'),
            'telefono' => $request->validated('telefono'),
            'contrasena' => $request->validated('contrasena'),
            'activo' => $request->boolean('activo', true),
        ]);

        $usuario->syncRoles([$request->validated('rol')]);

        return redirect()
            ->route('usuarios.index')
            ->with('exito', "Usuario {$usuario->nombre} registrado correctamente.");
    }

    public function editar(Usuario $usuario): View
    {
        $roles = Role::orderBy('name')->pluck('name');
        $rolActual = $usuario->roles->first()?->name;

        return view('usuarios.edit', compact('usuario', 'roles', 'rolActual'));
    }

    public function actualizar(ActualizarUsuarioRequest $request, Usuario $usuario): RedirectResponse
    {
        $activo = $request->boolean('activo');

        if ($usuario->id === $request->user()->id && ! $activo) {
            return back()
                ->withInput()
                ->with('error', 'No puedes desactivar tu propia cuenta mientras tienes la sesión iniciada.');
        }

        $datos = [
            'nombre' => $request->validated('nombre'),
            'correo' => $request->validated('correo'),
            'telefono' => $request->validated('telefono'),
            'activo' => $activo,
        ];

        if ($request->filled('contrasena')) {
            $datos['contrasena'] = $request->validated('contrasena');
        }

        $usuario->update($datos);
        $usuario->syncRoles([$request->validated('rol')]);

        return redirect()
            ->route('usuarios.index')
            ->with('exito', "Usuario {$usuario->nombre} actualizado correctamente.");
    }

    public function eliminar(Request $request, Usuario $usuario): RedirectResponse
    {
        if ($usuario->id === $request->user()->id) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta de usuario.');
        }

        $usuario->delete();

        return redirect()
            ->route('usuarios.index')
            ->with('exito', 'Usuario eliminado correctamente.');
    }
}

