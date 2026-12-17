<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Inicio: según la sesión, va al inventario o al login
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('productos.index')
        : redirect()->route('login');
});

// Solo para invitados (si ya hay sesión, redirige al inicio)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Solo para usuarios autenticados: cualquier acceso directo por URL sin sesión va al login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // index, create, store, edit, update, destroy (sin la vista "show")
    Route::resource('productos', ProductoController::class)->except('show');
});
