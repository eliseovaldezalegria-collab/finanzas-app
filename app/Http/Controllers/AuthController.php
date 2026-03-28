<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    // Procesar login (comparación en texto plano)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        // Buscar usuario por email
        $user = User::where('email', $request->email)->first();
        
        // Verificar si existe y si la contraseña coincide (texto plano)
        if ($user && $user->password === $request->password) {
            Auth::login($user);
            return redirect()->route('dashboard')->with('success', '¡Bienvenido ' . $user->name . '!');
        }
        
        return back()->with('error', 'Correo o contraseña incorrectos');
    }
    
    // Mostrar formulario de registro
    public function showRegisterForm()
    {
        return view('auth.register');
    }
    
    // Procesar registro
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:4'
        ]);
        
        // Crear usuario con contraseña en texto plano
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);
        
        Auth::login($user);
        
        return redirect()->route('dashboard')->with('success', '¡Registro exitoso! Bienvenido ' . $user->name);
    }
    
    // Cerrar sesión
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente');
    }
}