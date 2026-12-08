<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialEstado extends Model
{
    protected $table = 'historialestadopostulacion';
    protected $primaryKey = 'idhistorialestadopostulacion';
    public $timestamps = false;
    
    protected $fillable = [
        'fechacambio',
        'estadoidestado',
        'postulacionidpostulacion',
        'usuarioadministrador',
        'usuarioRRHH'
    ];
    
    // El historial pertenece a un estado
    public function estado()
    {
        return $this->belongsTo(Estado::class, 'estadoidestado', 'idestado');
    }
    
    // El historial pertenece a una postulación
    public function postulacion()
    {
        return $this->belongsTo(Postulacion::class, 'postulacionidpostulacion', 'idpostulacion');
    }
    
    // El historial fue creado por un administrador
    public function administrador()
    {
        return $this->belongsTo(Usuario::class, 'usuarioadministrador', 'idusuario');
    }
    
    // El historial fue creado por un RRHH
    public function usuarioRRHH()
    {
        return $this->belongsTo(Usuario::class, 'usuarioRRHH', 'idusuario');
    }
}