<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf; // Importar DomPDF
use App\Models\Usuario;
use App\Models\OfertaLaboral;
use App\Models\HojaVida;
use App\Models\Postulacion;
use App\Models\HistorialEstado;
use App\Models\Estado;

class ReporteController extends Controller
{
    // Middleware para asegurar que solo Admin o RRHH vean los reportes
    public function __construct()
    {
        // Nota: Más adelante en el proyecto se usará middleware, pero por ahora se valida la sesión
    }

    private function verificarPermiso()
    {
        if (!Session::has('rol') || (Session::get('rol') != 'RRHH' && Session::get('rol') != 'Administrador')) {
            return redirect('/login')->with('error', 'No tienes permisos para ver reportes');
        }
        return true;
    }

    /* ==========================================
       1. REPORTE DE USUARIOS
       ========================================== */
    public function usuarios()
    {
        if (!$this->verificarPermiso()) return;
        $usuarios = Usuario::orderBy('rol', 'asc')->get();
        return view('reportes.reporteusuarios', compact('usuarios'));
    }

    public function usuariosPDF()
    {
        if (!$this->verificarPermiso()) return;
        $usuarios = Usuario::orderBy('rol', 'asc')->get();
        $pdf = Pdf::loadView('reportes.pdf_usuarios', compact('usuarios'));
        return $pdf->download('Reporte_Usuarios.pdf');
    }

    /* ==========================================
       2. REPORTE DE OFERTAS
       ========================================== */
    public function ofertas()
    {
        if (!$this->verificarPermiso()) return;
        $ofertas = OfertaLaboral::orderBy('fechapublicacion', 'desc')->get();
        return view('reportes.reporteofertas', compact('ofertas'));
    }

    public function ofertasPDF()
    {
        if (!$this->verificarPermiso()) return;
        $ofertas = OfertaLaboral::orderBy('fechapublicacion', 'desc')->get();
        $pdf = Pdf::loadView('reportes.pdf_ofertas', compact('ofertas'));
        return $pdf->download('Reporte_Ofertas.pdf');
    }

    /* ==========================================
       3. REPORTE DE HOJAS DE VIDA
       ========================================== */
    public function hojasVida()
    {
        if (!$this->verificarPermiso()) return;
        // El 'with' hace el JOIN automáticamente (Eager Loading)
        $hojasVida = HojaVida::with('aspirante')->orderBy('fechasubida', 'desc')->get();
        return view('reportes.reportehojasvida', compact('hojasVida'));
    }

    public function hojasVidaPDF()
    {
        if (!$this->verificarPermiso()) return;
        $hojasVida = HojaVida::with('aspirante')->orderBy('fechasubida', 'desc')->get();
        $pdf = Pdf::loadView('reportes.pdf_hojasvida', compact('hojasVida'));
        return $pdf->download('Reporte_Hojas_de_Vida.pdf');
    }

    /* ==========================================
       4. REPORTE DE POSTULACIONES
       ========================================== */
    public function postulaciones(Request $request)
    {
        if (!$this->verificarPermiso()) return;
        
        $filtro = $request->input('filtro');
        
        $query = Postulacion::with(['aspirante', 'ofertaLaboral']);
        
        if ($filtro) {
            $query->whereHas('ofertaLaboral', function($q) use ($filtro) {
                $q->where('titulo', 'like', '%' . $filtro . '%');
            });
        }
        
        $postulaciones = $query->orderBy('fechapostulacion', 'desc')->get();
        return view('reportes.reportepostulaciones', compact('postulaciones', 'filtro'));
    }

    public function postulacionesPDF(Request $request)
    {
        if (!$this->verificarPermiso()) return;
        $filtro = $request->input('filtro');
        
        $query = Postulacion::with(['aspirante', 'ofertaLaboral']);
        if ($filtro) {
            $query->whereHas('ofertaLaboral', function($q) use ($filtro) {
                $q->where('titulo', 'like', '%' . $filtro . '%');
            });
        }
        
        $postulaciones = $query->orderBy('fechapostulacion', 'desc')->get();
        $pdf = Pdf::loadView('reportes.pdf_postulaciones', compact('postulaciones', 'filtro'));
        $nombreArchivo = $filtro ? 'Postulaciones_' . str_replace(' ', '_', $filtro) . '.pdf' : 'Reporte_Postulaciones.pdf';
        return $pdf->download($nombreArchivo);
    }

    /* ==========================================
       5. REPORTE DE HISTORIAL DE ESTADOS
       ========================================== */
    public function historial(Request $request)
    {
        if (!$this->verificarPermiso()) return;
        
        $filtro = $request->input('filtro');
        
        $query = HistorialEstado::with([
            'estado', 
            'postulacion.aspirante', 
            'postulacion.ofertaLaboral'
        ]);
        
        if ($filtro) {
            $query->where('estadoidestado', $filtro);
        }
        
        $historial = $query->orderBy('fechacambio', 'desc')->get();
        $estados = Estado::all();
        
        return view('reportes.reportehistorial', compact('historial', 'estados', 'filtro'));
    }

    public function historialPDF(Request $request)
    {
        if (!$this->verificarPermiso()) return;
        $filtro = $request->input('filtro');
        
        $query = HistorialEstado::with([
            'estado', 
            'postulacion.aspirante', 
            'postulacion.ofertaLaboral'
        ]);
        
        if ($filtro) {
            $query->where('estadoidestado', $filtro);
        }
        
        $historial = $query->orderBy('fechacambio', 'desc')->get();
        $pdf = Pdf::loadView('reportes.pdf_historial', compact('historial', 'filtro'));
        return $pdf->download('Reporte_Historial_Estados.pdf');
    }
}