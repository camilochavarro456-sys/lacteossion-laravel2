<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Usuario;
use App\Models\Estado;

class AdminController extends Controller
{
    /**
     * Mostrar el panel de administrador
     */
    public function index()
    {
        // Validar que sea administrador
        if (!Session::has('rol') || Session::get('rol') != 'Administrador') {
            return redirect('/login')->with('error', 'Debes iniciar sesión como administrador');
        }

        return view('inicios.inicioadmin');
    }

    /**
     * Mostrar formulario para registrar administrador
     */
    public function registroAdmin()
    {
        if (!Session::has('rol') || Session::get('rol') != 'Administrador') {
            return redirect('/login');
        }

        return view('administradores.registroadmin');
    }

    /**
     * Agregar nuevo administrador
     */
    public function agregarAdmin(Request $request)
    {
        if (!Session::has('rol') || Session::get('rol') != 'Administrador') {
            return redirect('/login');
        }

        // Validar datos
        $request->validate([
            'nombre' => 'required|string|max:45',
            'apellido' => 'required|string|max:45',
            'correo' => 'required|email|unique:usuario,correo',
            'contrasena' => 'required|min:6',
            'rol' => 'required|in:Administrador,RRHH,Aspirante',
            'telefono' => 'required|numeric',
            'direccion' => 'required|string|max:45',
        ]);

        // Crear usuario
        Usuario::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'correo' => $request->correo,
            'contrasena' => $request->contrasena,
            'rol' => $request->rol,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
        ]);

        return redirect()->route('admin.index')->with('success', 'Usuario registrado exitosamente');
    }

    /**
     * Mostrar formulario para registrar estado
     */
    public function registroEstado()
    {
        if (!Session::has('rol') || Session::get('rol') != 'Administrador') {
            return redirect('/login');
        }

        return view('administradores.registroestado');
    }

    /**
     * Agregar nuevo estado
     */
    public function agregarEstado(Request $request)
    {
        if (!Session::has('rol') || Session::get('rol') != 'Administrador') {
            return redirect('/login');
        }

        // Validar datos
        $request->validate([
            'nombreestado' => 'required|string|max:45',
            'descripcion' => 'required|string|max:250',
            'tipoestado' => 'required|string|max:45',
            'etapa' => 'required|string|max:45',
        ]);

        // Crear estado
        Estado::create([
            'nombreestado' => $request->nombreestado,
            'descripcion' => $request->descripcion,
            'tipoestado' => $request->tipoestado,
            'etapa' => $request->etapa,
            'fechacreacion' => now(),
            'fechaactualizacion' => now(),
        ]);

        return redirect()->route('admin.index')->with('success', 'Estado registrado exitosamente');
    }
}