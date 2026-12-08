<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfertaLaboral extends Model
{
    protected $table = 'ofertalaboral';
    protected $primaryKey = 'idofertalaboral';
    public $timestamps = false;
    
    protected $fillable = [
        'titulo',
        'descripcion',
        'requisitos',
        'ubicacion',
        'fechapublicacion',
        'idusuarioRRHH'
    ];
    
    // La oferta fue creada por un usuario RRHH
    public function usuarioRRHH()
    {
        return $this->belongsTo(Usuario::class, 'idusuarioRRHH', 'idusuario');
    }
    
    // Una oferta puede tener muchas postulaciones
    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class, 'ofertalaboralidofertalaboral', 'idofertalaboral');
    }
}