<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class AuthController extends Controller
{
    /**
     * Mostrar el formulario de login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Procesar el login
     */
    public function login(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required',
        ]);

        // Buscar usuario por correo
        $usuario = Usuario::where('correo', $request->correo)->first();

        // Verificar si existe y la contraseña es correcta
        if ($usuario && $usuario->contrasena === $request->contrasena) {
            // Guardar en sesión
            session([
                'idusuario' => $usuario->idusuario,
                'nombre' => $usuario->nombre,
                'rol' => $usuario->rol,
            ]);

            // Redirigir según el rol
            switch ($usuario->rol) {
                case 'Administrador':
                    return redirect()->route('admin.index');
                case 'RRHH':
                    return redirect()->route('rrhh.index');
                case 'Aspirante':
                    return redirect()->route('aspirante.index');
                default:
                    return redirect('/');
            }
        }

        // Si las credenciales son incorrectas
        return back()->withErrors([
            'correo' => 'Las credenciales ingresadas no son correctas.',
        ])->withInput();
    }

    /**
     * Cerrar sesión
     */
    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}