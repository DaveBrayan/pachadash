<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Muestra la vista de gestión de usuarios con datos reales de MySQL.
     */
    public function index(Request $request)
    {
        $users = User::orderBy('id', 'asc')->get();

        if ($request->wantsJson()) {
            return response()->json($users);
        }

        return view('usuarios.index', compact('users'));
    }

    /**
     * Registra un nuevo usuario en la base de datos MySQL.
     * La contraseña se genera automáticamente de forma segura y se retorna
     * para permitir su envío o copia inmediata a WhatsApp.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:150',
            'apellidos' => 'required|string|max:150',
            'cargo' => 'nullable|string|max:150',
            'email' => 'required|email|max:191|unique:users,email',
            'telefono' => 'nullable|string|max:50',
            'rol' => 'required|string|max:50',
            'sistemas' => 'nullable|array',
            'permisos' => 'nullable|string|max:100',
            'two_factor_enabled' => 'nullable|boolean',
        ]);

        // Contraseña provisional generada automáticamente
        $rawPassword = 'Pacha' . rand(1000, 9999) . '!';

        $user = User::create([
            'nombres' => $validated['nombres'],
            'apellidos' => $validated['apellidos'],
            'name' => trim($validated['nombres'] . ' ' . $validated['apellidos']),
            'cargo' => $validated['cargo'] ?? 'Colaborador',
            'email' => $validated['email'],
            'telefono' => $validated['telefono'] ?? null,
            'rol' => $validated['rol'],
            'sistemas' => $request->input('sistemas') ?: ['Landing'],
            'permisos' => $request->input('permisos') ?: ($validated['rol'] === 'Admin' ? 'Total (SuperAdmin)' : 'Edición Básica'),
            'estado' => 'Activo',
            'password' => Hash::make($rawPassword),
            'must_change_password' => true, // Siempre obligar a cambiarla en su primer login
            'two_factor_enabled' => $request->boolean('two_factor_enabled', false),
            'two_factor_secret' => $request->boolean('two_factor_enabled', false) ? 'PACHA-2FA-' . strtoupper(Str::random(8)) : null,
            'password_reset_token' => 'PCH-RST-' . strtoupper(Str::random(12)),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => '¡Usuario ' . $user->name . ' registrado con éxito en la base de datos!',
                'user' => $user,
                'plain_password' => $rawPassword,
                'login_url' => url('/login'),
            ], 201);
        }

        return redirect()->route('usuarios')->with('status', 'Usuario creado correctamente.');
    }

    /**
     * Actualiza un usuario existente en MySQL.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nombres' => 'required|string|max:150',
            'apellidos' => 'required|string|max:150',
            'cargo' => 'nullable|string|max:150',
            'email' => 'required|email|max:191|unique:users,email,' . $user->id,
            'telefono' => 'nullable|string|max:50',
            'rol' => 'required|string|max:50',
            'sistemas' => 'nullable|array',
            'permisos' => 'nullable|string|max:100',
            'estado' => 'nullable|string|max:30',
        ]);

        $validated['name'] = trim($validated['nombres'] . ' ' . $validated['apellidos']);
        if ($request->has('sistemas')) {
            $validated['sistemas'] = $request->input('sistemas');
        }

        $user->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => '¡Usuario actualizado con éxito!',
                'user' => $user
            ]);
        }

        return redirect()->route('usuarios')->with('status', 'Usuario actualizado con éxito.');
    }

    /**
     * Elimina un usuario de MySQL.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $name = $user->name;
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => "Usuario $name eliminado correctamente del sistema."
        ]);
    }

    /**
     * Restablece la contraseña de un usuario en MySQL y genera token.
     */
    public function resetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $tempPass = 'PachaRst' . rand(1000, 9999) . '!';
        $token = 'PCH-RST-' . strtoupper(Str::random(12));

        $user->password = Hash::make($tempPass);
        $user->must_change_password = true; // Forzar cambio al ingresar
        $user->password_reset_token = $token;
        $user->save();

        return response()->json([
            'success' => true,
            'temp_password' => $tempPass,
            'token' => $token,
            'message' => "Contraseña provisional generada para {$user->name}: $tempPass (El usuario deberá cambiarla al iniciar sesión)."
        ]);
    }

    /**
     * Alterna o restablece el estado de 2FA para un usuario.
     */
    public function toggle2FA(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->two_factor_enabled = !$user->two_factor_enabled;

        if ($user->two_factor_enabled && empty($user->two_factor_secret)) {
            $user->two_factor_secret = 'PACHA-2FA-' . strtoupper(Str::random(8));
        }

        $user->save();

        return response()->json([
            'success' => true,
            'two_factor_enabled' => $user->two_factor_enabled,
            'two_factor_secret' => $user->two_factor_secret,
            'message' => "2FA de {$user->name} " . ($user->two_factor_enabled ? 'activado' : 'desactivado') . " con éxito."
        ]);
    }
}
