<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PachalabCmsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — PachaDash Ecosistema Central
|--------------------------------------------------------------------------
*/

// Entrada Inicial — Ingreso obligatorio por Login
Route::get('/', function () {
    if (Illuminate\Support\Facades\Auth::check()) {
        if (Illuminate\Support\Facades\Auth::user()->must_change_password) {
            return redirect()->route('password.first_login');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Dashboard Principal
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

// CMS PachaLab — Guardar y Obtener contenidos dinámicos (Base de Datos & Sincronización)
Route::post('/api/pachalab/save-page', [PachalabCmsController::class, 'savePage'])->name('pachalab.save-page');
Route::get('/api/pachalab/get-content', [PachalabCmsController::class, 'getContent'])->name('pachalab.get-content');
Route::get('/api/pachalab/get-mail-config', [PachalabCmsController::class, 'getMailConfig'])->name('pachalab.get-mail-config');
Route::post('/api/pachalab/save-mail-config', [PachalabCmsController::class, 'saveMailConfig'])->name('pachalab.save-mail-config');
Route::post('/api/pachalab/test-mail-config', [PachalabCmsController::class, 'testMailConfig'])->name('pachalab.test-mail-config');

// Bandeja de Cotizaciones PachaLab
Route::get('/api/pachalab/dashboard-stats', [PachalabCmsController::class, 'getDashboardStats'])->name('pachalab.dashboard-stats');
Route::get('/api/pachalab/cotizaciones', [PachalabCmsController::class, 'getCotizaciones'])->name('pachalab.cotizaciones');
Route::post('/api/pachalab/cotizaciones/{id}/estado', [PachalabCmsController::class, 'updateCotizacionEstado'])->name('pachalab.cotizaciones.estado');
Route::delete('/api/pachalab/cotizaciones/{id}', [PachalabCmsController::class, 'deleteCotizacion'])->name('pachalab.cotizaciones.delete');

// Autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

// Primer Login — Cambio obligatorio de contraseña
Route::get('/primer-login', [AuthController::class, 'showFirstLoginPasswordChange'])->name('password.first_login');
Route::post('/primer-login', [AuthController::class, 'updateFirstLoginPassword'])->name('password.first_login.update');

// Perfil de Usuario (Datos, Avatar, Contraseña, 2FA, Token Reset)
Route::get('/perfil', [ProfileController::class, 'show'])->name('perfil');
Route::post('/perfil/datos', [ProfileController::class, 'updateData'])->name('perfil.update_data');
Route::post('/perfil/avatar', [ProfileController::class, 'updateAvatar'])->name('perfil.update_avatar');
Route::post('/perfil/password', [ProfileController::class, 'updatePassword'])->name('perfil.update_password');
Route::post('/perfil/2fa', [ProfileController::class, 'toggle2FA'])->name('perfil.toggle_2fa');
Route::post('/perfil/reset-token', [ProfileController::class, 'generateResetToken'])->name('perfil.reset_token');

// Gestión de Usuarios y Accesos en MySQL
Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios');
Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
Route::put('/usuarios/{id}', [UserController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->name('usuarios.destroy');
Route::post('/usuarios/{id}/reset-password', [UserController::class, 'resetPassword'])->name('usuarios.reset_password');
Route::post('/usuarios/{id}/toggle-2fa', [UserController::class, 'toggle2FA'])->name('usuarios.toggle_2fa');

// Ajustes del Sistema
Route::get('/ajustes', function () {
    return view('ajustes.index');
})->name('ajustes');
