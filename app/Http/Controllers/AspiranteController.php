<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Models\Usuario;
use App\Models\HojaVida;
use App\Models\OfertaLaboral;
use App\Models\Postulacion;

class AspiranteController extends Controller
{
    /**
     * Mostrar el panel del aspirante
     */
    public function index()
    {
        if (!Session::has('rol') || Session::get('rol') != 'Aspirante') {
            return redirect('/login')->with('error', 'Debes iniciar sesión como aspirante');
        }

        return view('inicios.inicio');
    }

    /**
     * Mostrar formulario de registro de aspirante
     */
    public function registro()
    {
        return view('aspirantes.registroaspir');
    }

    /**
     * Agregar nuevo aspirante
     */
    public function agregarAspirante(Request $request)
    {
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
            'rol' => 'Aspirante',
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
        ]);

        return redirect('/login')->with('success', '¡Registro exitoso! Ahora puedes iniciar sesión.');
    }

    /**
     * Mostrar formulario para subir hoja de vida
     */
    public function registroHojaVida()
    {
        if (!Session::has('rol') || Session::get('rol') != 'Aspirante') {
            return redirect('/login');
        }

        return view('aspirantes.registrohojavida');
    }

    /**
     * Procesar la subida de la hoja de vida
     */
    public function agregarHojaVida(Request $request)
    {
        if (!Session::has('rol') || Session::get('rol') != 'Aspirante') {
            return redirect('/login');
        }

        $request->validate([
            'perfilprofesional' => 'required|string|max:250',
            'archivo' => 'required|file|mimes:pdf,doc,docx|max:2048', // Solo PDF o Word
        ]);

        // Guardar el archivo en storage/app/public/uploads/cv
        $rutaArchivo = $request->file('archivo')->store('uploads/cv', 'public');

        HojaVida::create([
            'perfilprofesional' => $request->perfilprofesional,
            'archivo' => $rutaArchivo,
            'fechasubida' => now(),
            'idusuarioaspirante' => Session::get('idusuario'),
            'idusuarioRRHH' => 2, // Por defecto Yuri (RRHH)
        ]);

        return redirect()->route('aspirante.index')->with('success', 'Hoja de vida subida exitosamente');
    }

    /**
     * Mostrar ofertas disponibles para postularse
     */
    public function postularse()
    {
        if (!Session::has('rol') || Session::get('rol') != 'Aspirante') {
            return redirect('/login');
        }

        // Obtener todas las ofertas laborales
        $ofertas = OfertaLaboral::orderBy('fechapublicacion', 'desc')->get();

        return view('aspirantes.postularse', compact('ofertas'));
    }

    /**
     * Procesar la postulación a una oferta
     */
    public function agregarPostulacion(Request $request)
    {
        if (!Session::has('rol') || Session::get('rol') != 'Aspirante') {
            return redirect('/login');
        }

        $request->validate([
            'ofertalaboralidofertalaboral' => 'required|exists:ofertalaboral,idofertalaboral',
        ]);

        // Verificar si ya se postuló a esta oferta
        $yaPostulado = Postulacion::where('idusuarioaspirante', Session::get('idusuario'))
                                  ->where('ofertalaboralidofertalaboral', $request->ofertalaboralidofertalaboral)
                                  ->exists();

        if ($yaPostulado) {
            return back()->with('error', 'Ya te has postulado a esta oferta anteriormente.');
        }

        Postulacion::create([
            'fechapostulacion' => now(),
            'idusuarioaspirante' => Session::get('idusuario'),
            'ofertalaboralidofertalaboral' => $request->ofertalaboralidofertalaboral,
        ]);

        return redirect()->route('aspirante.index')->with('success', '¡Te has postulado exitosamente!');
    }
}