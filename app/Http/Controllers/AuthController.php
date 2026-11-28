<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Muestra la vista de login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            if (Auth::user()->must_change_password) {
                return redirect()->route('password.first_login');
            }
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Procesa la autenticación contra la base de datos MySQL.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Credenciales inválidas. Revisa tu correo o contraseña.',
                ], 422);
            }
            return back()->withErrors(['email' => 'Credenciales inválidas.'])->withInput();
        }

        // Iniciar sesión
        $remember = $request->boolean('remember', true);
        Auth::login($user, $remember);

        // Actualizar último acceso
        $user->update(['ultimo_acceso' => now()]);

        // Verificar si es su primer login y debe cambiar contraseña
        $mustChange = (bool) $user->must_change_password;
        $redirectUrl = $mustChange ? route('password.first_login') : route('dashboard');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'must_change_password' => $mustChange,
                'redirect' => $redirectUrl,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'cargo' => $user->cargo,
                    'rol' => $user->rol,
                ]
            ]);
        }

        return redirect()->intended($redirectUrl);
    }

    /**
     * Muestra la vista obligatoria para cambiar contraseña en primer login.
     */
    public function showFirstLoginPasswordChange()
    {
        $user = Auth::user();
        if (!$user) {
            // Usuario demo si no hay sesión abierta para pruebas
            $user = User::where('must_change_password', true)->first() ?? User::first();
        }
        return view('auth.first_login', compact('user'));
    }

    /**
     * Guarda la nueva contraseña del primer inicio de sesión.
     */
    public function updateFirstLoginPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ], [
            'password.required' => 'La nueva contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);

        $user = Auth::user();
        if (!$user) {
            $user = User::where('email', $request->input('email'))->first();
            if (!$user) {
                return redirect()->route('login');
            }
        }

        $user->password = Hash::make($request->input('password'));
        $user->must_change_password = false;
        $user->last_password_change_at = now();
        $user->save();

        Auth::login($user);

        return redirect()->route('dashboard')->with('status', '¡Contraseña actualizada con éxito! Bienvenido al ecosistema PachaDash.');
    }

    /**
     * Cierra la sesión activa.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Sesión cerrada correctamente.');
    }
}
