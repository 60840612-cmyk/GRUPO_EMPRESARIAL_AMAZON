<?php

namespace App\Http\Controllers\Autenticacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Autenticacion\IngresoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class IngresoController extends Controller
{
    public function mostrarFormulario(): View
    {
        return view('autenticacion.ingresar');
    }

    public function ingresar(IngresoRequest $request): RedirectResponse
    {
        $credenciales = [
            'correo' => $request->validated('correo'),
            'password' => $request->validated('contrasena'),
        ];
        $recordar = $request->boolean('recordar');

        if (! Auth::attempt($credenciales, $recordar)) {
            return back()
                ->withInput($request->only('correo', 'recordar'))
                ->withErrors([
                    'correo' => 'Las credenciales ingresadas son incorrectas.',
                ]);
        }

        if (! Auth::user()?->activo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('correo'))
                ->withErrors([
                    'correo' => 'Tu cuenta se encuentra desactivada. Contacta al administrador.',
                ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('panel'));
    }

    public function salir(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('ingresar');
    }
}

