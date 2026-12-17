<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Autenticación manual: registro, inicio y cierre de sesión.
 */
class AuthController extends Controller
{
    // ---------- Registro ----------

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'], // exige password_confirmation
        ]);

        $usuario = User::create([
            'name'     => $datos['name'],
            'email'    => $datos['email'],
            'password' => Hash::make($datos['password']), // la contraseña nunca se guarda en texto plano
        ]);

        // Inicia sesión automáticamente tras registrarse
        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('productos.index')
            ->with('success', "¡Bienvenido a TechStore, {$usuario->name}! Tu cuenta fue creada correctamente.");
    }

    // ---------- Inicio de sesión ----------

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credenciales, $request->boolean('remember'))) {
            // Evita la fijación de sesión: genera un nuevo ID tras autenticar
            $request->session()->regenerate();

            return redirect()->intended(route('productos.index'));
        }

        // Credenciales incorrectas: vuelve al formulario conservando solo el email
        return back()
            ->withErrors(['email' => 'El correo o la contraseña no son correctos.'])
            ->onlyInput('email');
    }

    // ---------- Cierre de sesión ----------

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();      // destruye la sesión actual
        $request->session()->regenerateToken(); // renueva el token CSRF

        return redirect()->route('login')
            ->with('success', 'Cerraste sesión correctamente.');
    }
}
