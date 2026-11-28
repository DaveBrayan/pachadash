<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Obtiene el usuario activo o el usuario principal predeterminado.
     */
    protected function resolveUser(): User
    {
        return Auth::user() ?? User::where('email', 'admin@pachabol.com')->first() ?? User::first();
    }

    /**
     * Muestra la vista de Perfil de Usuario.
     */
    public function show()
    {
        $user = $this->resolveUser();
        return view('perfil.index', compact('user'));
    }

    /**
     * Actualiza los datos personales (nombres, apellidos, cargo, correo, teléfono).
     */
    public function updateData(Request $request)
    {
        $user = $this->resolveUser();

        $validated = $request->validate([
            'nombres' => 'required|string|max:150',
            'apellidos' => 'required|string|max:150',
            'cargo' => 'nullable|string|max:150',
            'email' => 'required|email|max:191|unique:users,email,' . $user->id,
            'telefono' => 'nullable|string|max:50',
        ]);

        $validated['name'] = trim($validated['nombres'] . ' ' . $validated['apellidos']);

        $user->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => '¡Datos personales actualizados correctamente!',
                'user' => $user
            ]);
        }

        return back()->with('status', 'Datos personales actualizados correctamente.');
    }

    /**
     * Actualiza la foto de perfil o avatar.
     */
    public function updateAvatar(Request $request)
    {
        $user = $this->resolveUser();

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('avatars', $filename, 'public');
            $user->avatar = '/storage/' . $path;
        } elseif ($request->filled('avatar_data')) {
            $user->avatar = $request->input('avatar_data');
        }

        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'avatar' => $user->avatar,
                'message' => 'Foto de perfil actualizada con éxito.'
            ]);
        }

        return back()->with('status', 'Foto de perfil actualizada con éxito.');
    }

    /**
     * Restablece / actualiza la contraseña del usuario.
     */
    public function updatePassword(Request $request)
    {
        $user = $this->resolveUser();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Debes ingresar tu contraseña actual.',
            'password.required' => 'La nueva contraseña es requerida.',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);

        if (!Hash::check($request->input('current_password'), $user->password)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'La contraseña actual no es correcta.',
                ], 422);
            }
            return back()->withErrors(['current_password' => 'La contraseña actual no es correcta.']);
        }

        $user->password = Hash::make($request->input('password'));
        $user->last_password_change_at = now();
        $user->must_change_password = false;
        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => '¡Contraseña actualizada correctamente!'
            ]);
        }

        return back()->with('status', '¡Contraseña actualizada correctamente!');
    }

    /**
     * Activa o desactiva la autenticación de dos factores (2FA).
     */
    public function toggle2FA(Request $request)
    {
        $user = $this->resolveUser();

        $enable = $request->boolean('enable', !$user->two_factor_enabled);
        $user->two_factor_enabled = $enable;

        if ($enable && empty($user->two_factor_secret)) {
            $user->two_factor_secret = 'PACHA-2FA-' . strtoupper(Str::random(8));
        }

        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'two_factor_enabled' => $user->two_factor_enabled,
                'two_factor_secret' => $user->two_factor_secret,
                'message' => $user->two_factor_enabled 
                    ? '2FA Activado: Tu cuenta ahora está protegida con verificación en dos pasos.' 
                    : '2FA Desactivado correctamente.'
            ]);
        }

        return back()->with('status', 'Estado de 2FA modificado correctamente.');
    }

    /**
     * Genera un token seguro para restablecimiento de contraseña.
     */
    public function generateResetToken(Request $request)
    {
        $user = $this->resolveUser();
        $token = 'PCH-RST-' . strtoupper(Str::random(16));
        $user->password_reset_token = $token;
        $user->save();

        return response()->json([
            'success' => true,
            'token' => $token,
            'message' => 'Token de restablecimiento generado con éxito.'
        ]);
    }
}
