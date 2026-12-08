<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    // Nombre de la tabla
    protected $table = 'usuario';
    
    // Llave primaria
    protected $primaryKey = 'idusuario';
    
    // No se usa timestamps de Laravel (Se usan unos campos propios de fecha)
    public $timestamps = false;
    
    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'contrasena',
        'rol',
        'telefono',
        'direccion'
    ];
    
    // Esto es para ocultar la contraseña
    protected $hidden = [
        'contrasena',
    ];
    
    // Un usuario puede tener muchas hojas de vida (como aspirante)
    public function hojasVida()
    {
        return $this->hasMany(HojaVida::class, 'idusuarioaspirante', 'idusuario');
    }
    
    // Un usuario RRHH puede crear muchas ofertas
    public function ofertasLaborales()
    {
        return $this->hasMany(OfertaLaboral::class, 'idusuarioRRHH', 'idusuario');
    }
    
    // Un usuario puede tener muchas postulaciones
    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class, 'idusuarioaspirante', 'idusuario');
    }
}