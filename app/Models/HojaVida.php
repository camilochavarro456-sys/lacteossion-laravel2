<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HojaVida extends Model
{
    protected $table = 'hojavida';
    protected $primaryKey = 'idhojavida';
    public $timestamps = false;
    
    protected $fillable = [
        'archivo',
        'perfilprofesional',
        'fechasubida',
        'idusuarioaspirante',
        'idusuarioRRHH'
    ];
    
    // La hoja de vida pertenece a un aspirante
    public function aspirante()
    {
        return $this->belongsTo(Usuario::class, 'idusuarioaspirante', 'idusuario');
    }
    
    // La hoja de vida fue revisada por un RRHH
    public function usuarioRRHH()
    {
        return $this->belongsTo(Usuario::class, 'idusuarioRRHH', 'idusuario');
    }
}