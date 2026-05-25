<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se registran todas las rutas de la aplicación web.
| Todas se vinculan directamente con el controlador correspondiente.
|
*/

// Ruta principal que redirige automáticamente al formulario de registro
Route::get('/', function () {
    return redirect()->route('register');
});

// Ruta para mostrar la vista del formulario (Llama al método index del controlador)
Route::get('/register', [RegisterController::class, 'index'])->name('register');

// Ruta para procesar la inserción de datos (Llama al método store del controlador)
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Ruta temporal para el Login (Para evitar errores si se hace clic en enlaces internos)
Route::get('/login', function () {
    return view('login');
})->name('login');