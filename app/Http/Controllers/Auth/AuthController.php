<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'telefono' => ['required', 'string', 'regex:/^9[0-9]{8}$/'],
        ], ['telefono.regex' => 'Ingresa un celular de 9 dígitos que empiece por 9.']);

        $cliente = Role::where('nombre', 'Cliente')->where('estado', true)->firstOrFail();

        $user = DB::transaction(function () use ($datos, $cliente) {
            $user = User::create([
                'name' => $datos['name'],
                'email' => $datos['email'],
                'password' => $datos['password'],
                'telefono' => $datos['telefono'],
                'estado' => true,
            ]);
            $user->roles()->attach($cliente->id);
            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        if ($request->expectsJson()) {
            return response()->json(['redirect' => $request->session()->pull('url.intended')]);
        }
        return redirect()->intended(route('home'));
    }

    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credenciales['estado'] = true;

        if (!Auth::attempt($credenciales)) {
            throw ValidationException::withMessages([
                'email' => 'Credenciales incorrectas o cuenta inactiva.',
            ]);
        }

        $user = $request->user();
        if (!$user->hasRole('Administrador') && !$user->hasRole('Cliente')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            throw ValidationException::withMessages([
                'email' => 'La cuenta no tiene un rol activo.',
            ]);
        }

        $request->session()->regenerate();

        if ($request->expectsJson()) {
            return response()->json(['redirect' => $user->hasRole('Administrador') ? route('admin.dashboard') : $request->session()->pull('url.intended')]);
        }

        return $user->hasRole('Administrador')
            ? redirect()->route('admin.dashboard')
            : redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
