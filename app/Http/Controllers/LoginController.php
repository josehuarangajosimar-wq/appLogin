<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Muestra la interfaz de inicio de sesión premium.
     */
    public function index()
    {
        // Si el estudiante ya está autenticado en el navegador, lo redirige al registro
        if (Auth::check()) {
            return redirect()->route('register');
        }

        return view('login');
    }

    /**
     * Gestiona el intento de autenticación y acceso a la plataforma.
     */
    public function authenticate(Request $request)
    {
        // Validaciones estrictas con respuestas limpias en español
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'El correo electrónico es totalmente obligatorio para ingresar.',
            'email.email' => 'El formato del correo ingresado no es válido.',
            'password.required' => 'La contraseña de acceso es requerida.',
        ]);

        // Intentar realizar el cruce de datos e inicio de sesión en HeidiSQL
        if (Auth::attempt($credentials)) {
            // Regeneración segura de la sesión del servidor
            $request->session()->regenerate();

            return redirect()->route('register')->with('success', 'Has iniciado sesión correctamente.');
        }

        // Si los datos no coinciden, retorna el mensaje controlado protegiendo datos sensibles
        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    /**
     * Cierra la sesión del estudiante destruyendo de forma segura los rastros del servidor.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'La sesión ha sido destruida y cerrada correctamente.');
    }
}