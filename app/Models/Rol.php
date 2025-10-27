<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory;

    protected $table = 'roles'; // 
    protected $primaryKey = 'rol_id'; // 

    // Tu tabla 'roles' solo tiene 'fecha_creacion', no 'fecha_actualizacion'.
    // Para evitar errores, le decimos a Laravel que solo maneje 'created_at'.
    public $timestamps = true;
    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = null; // No hay columna 'updated_at'

    protected $fillable = ['nombre', 'descripcion', 'privilegios', 'activo'];

    // Un rol puede tener muchos usuarios
    public function usuarios()
    {
        return $this->hasMany(User::class, 'rol_id', 'rol_id');
    }
}