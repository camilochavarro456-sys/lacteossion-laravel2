<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'estado';
    protected $primaryKey = 'idestado';
    public $timestamps = false;
    
    protected $fillable = [
        'nombreestado',
        'descripcion',
        'tipoestado',
        'etapa',
        'fechacreacion',
        'fechaactualizacion'
    ];
    
    // Un estado puede aparecer en muchos historiales
    public function historialEstados()
    {
        return $this->hasMany(HistorialEstado::class, 'estadoidestado', 'idestado');
    }
}