<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postulacion extends Model
{
    protected $table = 'postulacion';
    protected $primaryKey = 'idpostulacion';
    public $timestamps = false;
    
    protected $fillable = [
        'fechapostulacion',
        'idusuarioaspirante',
        'ofertalaboralidofertalaboral'
    ];
    
    // La postulación pertenece a un aspirante
    public function aspirante()
    {
        return $this->belongsTo(Usuario::class, 'idusuarioaspirante', 'idusuario');
    }
    
    // La postulación es para una oferta laboral
    public function ofertaLaboral()
    {
        return $this->belongsTo(OfertaLaboral::class, 'ofertalaboralidofertalaboral', 'idofertalaboral');
    }
    
    // Una postulación puede tener muchos cambios de estado
    public function historialEstados()
    {
        return $this->hasMany(HistorialEstado::class, 'postulacionidpostulacion', 'idpostulacion');
    }
}