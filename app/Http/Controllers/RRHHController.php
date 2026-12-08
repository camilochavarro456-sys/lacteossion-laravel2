<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Usuario;
use App\Models\OfertaLaboral;
use App\Models\Postulacion;
use App\Models\Estado;
use App\Models\HistorialEstado;

class RRHHController extends Controller
{
    /**
     * Mostrar el panel de RRHH
     */
    public function index()
    {
        if (!Session::has('rol') || (Session::get('rol') != 'RRHH' && Session::get('rol') != 'Administrador')) {
            return redirect('/login')->with('error', 'Debes iniciar sesión como RRHH');
        }

        return view('inicios.inicioRRHH');
    }

    /**
     * Mostrar formulario para registrar RRHH
     */
    public function registroRRHH()
    {
        if (!Session::has('rol') || (Session::get('rol') != 'RRHH' && Session::get('rol') != 'Administrador')) {
            return redirect('/login');
        }

        return view('RRHH.registroRRHH');
    }

    /**
     * Agregar nuevo usuario RRHH
     */
    public function agregarRRHH(Request $request)
    {
        if (!Session::has('rol') || (Session::get('rol') != 'RRHH' && Session::get('rol') != 'Administrador')) {
            return redirect('/login');
        }

        $request->validate([
            'nombre' => 'required|string|max:45',
            'apellido' => 'required|string|max:45',
            'correo' => 'required|email|unique:usuario,correo',
            'contrasena' => 'required|min:6',
            'telefono' => 'required|numeric',
            'direccion' => 'required|string|max:45',
        ]);

        Usuario::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'correo' => $request->correo,
            'contrasena' => $request->contrasena,
            'rol' => 'RRHH',
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
        ]);

        return redirect()->route('rrhh.index')->with('success', 'Usuario RRHH registrado exitosamente');
    }

    /**
     * Mostrar formulario para registrar oferta laboral
     */
    public function registroOferta()
    {
        if (!Session::has('rol') || (Session::get('rol') != 'RRHH' && Session::get('rol') != 'Administrador')) {
            return redirect('/login');
        }

        return view('RRHH.registrooferta');
    }

    /**
     * Agregar nueva oferta laboral
     */
    public function agregarOferta(Request $request)
    {
        if (!Session::has('rol') || (Session::get('rol') != 'RRHH' && Session::get('rol') != 'Administrador')) {
            return redirect('/login');
        }

        $request->validate([
            'titulo' => 'required|string|max:45',
            'descripcion' => 'required|string|max:500',
            'requisitos' => 'required|string|max:250',
            'ubicacion' => 'required|string|max:50',
        ]);

        OfertaLaboral::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'requisitos' => $request->requisitos,
            'ubicacion' => $request->ubicacion,
            'fechapublicacion' => now(),
            'idusuarioRRHH' => Session::get('idusuario'),
        ]);

        return redirect()->route('rrhh.index')->with('success', 'Oferta laboral publicada exitosamente');
    }

    /**
     * Mostrar formulario para cambiar estado de postulación
     */
    public function cambiarEstado()
    {
        if (!Session::has('rol') || (Session::get('rol') != 'RRHH' && Session::get('rol') != 'Administrador')) {
            return redirect('/login');
        }

        // Obtener todas las postulaciones con datos del aspirante y oferta
        $postulaciones = Postulacion::with(['aspirante', 'ofertaLaboral'])
            ->orderBy('fechapostulacion', 'desc')
            ->get();

        // Obtener todos los estados disponibles
        $estados = Estado::all();

        return view('RRHH.cambiarestado', compact('postulaciones', 'estados'));
    }

    /**
     * Actualizar estado de postulación
     */
    public function actualizarEstado(Request $request)
    {
        if (!Session::has('rol') || (Session::get('rol') != 'RRHH' && Session::get('rol') != 'Administrador')) {
            return redirect('/login');
        }

        $request->validate([
            'idpostulacion' => 'required|exists:postulacion,idpostulacion',
            'idestado' => 'required|exists:estado,idestado',
        ]);

        // Crear registro en el historial
        HistorialEstado::create([
            'fechacambio' => now(),
            'estadoidestado' => $request->idestado,
            'postulacionidpostulacion' => $request->idpostulacion,
            'usuarioadministrador' => Session::get('rol') == 'Administrador' ? Session::get('idusuario') : 1,
            'usuarioRRHH' => Session::get('rol') == 'RRHH' ? Session::get('idusuario') : 2,
        ]);

        return redirect()->route('rrhh.cambiar.estado')->with('success', 'Estado actualizado exitosamente');
    }
}