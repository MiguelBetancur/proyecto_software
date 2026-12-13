<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function mostrarRegistro()
    {
        return view('auth.registro');
    }

    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'politica_aceptada' => 'required|accepted',
        ]);

        $usuario = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
            'politica_aceptada' => true,
        ]);

        Auth::login($usuario);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function iniciarSesion(Request $request)
    {
        $datos = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $usuario = User::where('email', $datos['email'])->first();

        if (!$usuario) {
            return back()->withErrors([
                'email' => 'Credenciales incorrectas.',
            ])->onlyInput('email');
        }

        if (!$usuario->activo) {
            return back()->withErrors([
                'email' => 'Esta cuenta se encuentra desactivada.',
            ])->onlyInput('email');
        }

        if ($usuario->bloqueado_hasta &&
            $usuario->bloqueado_hasta->isFuture()) {

            return back()->withErrors([
                'email' => 'Cuenta bloqueada temporalmente.',
            ])->onlyInput('email');
        }

        if ($usuario->bloqueado_hasta &&
            $usuario->bloqueado_hasta->isPast()) {

            $usuario->fallos = 0;
            $usuario->bloqueado_hasta = null;
            $usuario->save();
        }

        if (!Hash::check($datos['password'], $usuario->password)) {

            $usuario->fallos++;

            if ($usuario->fallos >= 5) {
                $usuario->bloqueado_hasta = now()->addMinutes(15);
            }

            $usuario->save();

            return back()->withErrors([
                'email' => 'Credenciales incorrectas.',
            ])->onlyInput('email');
        }

        $usuario->fallos = 0;
        $usuario->bloqueado_hasta = null;
        $usuario->save();

        Auth::login($usuario);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function cerrarSesion(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}