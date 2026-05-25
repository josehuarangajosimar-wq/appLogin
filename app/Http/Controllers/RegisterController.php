<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Muestra la interfaz de registro inyectando las carreras de la Base de Datos.
     */
    public function index()
    {
        // Trae todas las carreras configuradas en HeidiSQL
        $carrers = Career::all();
        
        // Retorna la vista pasando los datos requeridos por el bucle foreach
        return view('register', compact('carrers'));
    }

    /**
     * Procesa, valida e inserta las credenciales del estudiante de forma segura.
     */
    public function store(Request $request)
    {
        // Reglas estrictas de validación profesional con respuestas impecables en español
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'career_id' => ['required', 'exists:careers,id'],
            'terms' => ['required', 'accepted'],
        ], [
            'name.required' => 'El campo nombre es totalmente obligatorio.',
            'email.required' => 'El correo electrónico es indispensable para el registro.',
            'email.email' => 'El formato del correo ingresado no es válido.',
            'email.unique' => 'Este correo electrónico ya se encuentra registrado en el sistema.',
            'password.required' => 'La contraseña de acceso es requerida.',
            'password.min' => 'La contraseña debe contener una longitud mínima de 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'career_id.required' => 'Debe seleccionar un programa académico de la lista.',
            'career_id.exists' => 'La carrera seleccionada no es válida en nuestros registros.',
            'terms.accepted' => 'Debe marcar la casilla de aceptación de términos para continuar.',
        ]);

        // Inserción directa en el ecosistema de almacenamiento de HeidiSQL
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Encriptación de seguridad
            'career_id' => $request->career_id,
        ]);

        // Redirección con mensaje de éxito corporativo e innovador sin tecnicismos
        return redirect()->back()->with('success', 'Registro de estudiante completado con éxito. Tu perfil ya se encuentra activo en la plataforma.');
    }
}