<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Ruta temporal para cerrar sesión (ELIMINAR DESPUÉS)
Route::get('/logout-temp', function() {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
});

// Ruta raíz
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Rutas de autenticación (sin protección)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    
    Route::get('/doctores', function () {
        return view('doctores');
    })->name('doctores');

    Route::get('/pacientes', function () {
        return view('pacientes');
    })->name('pacientes');

    Route::get('/medicamentos', function () {
        return view('medicamentos');
    })->name('medicamentos');

    Route::get('/tratamientos', function () {
        return view('tratamientos');
    })->name('tratamientos');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

