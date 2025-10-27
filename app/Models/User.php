<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * La tabla asociada con el modelo.
     * Tu tabla se llama 'usuarios'.
     * 
     */
    protected $table = 'usuarios';

    /**
     * La clave primaria asociada con la tabla.
     * Tu clave primaria se llama 'usuario_id'.
     * 
     */
    protected $primaryKey = 'usuario_id';

    /**
     * Indica si el modelo debe tener timestamps.
     * Tú sí los tienes ('fecha_creacion', 'fecha_actualizacion').
     * 
     */
    public $timestamps = true;

    /**
     * Define el nombre de la columna 'created_at'.
     * 
     */
    const CREATED_AT = 'fecha_creacion';

    /**
     * Define el nombre de la columna 'updated_at'.
     * [cite: 11, 63]
     */
    const UPDATED_AT = 'fecha_actualizacion';

    /**
     * Los atributos que se pueden asignar masivamente.
     * 
     */
    protected $fillable = [
        'rol_id',
        'email',
        'password_hash', // Usaremos esto para la contraseña
        'nombre',
        'apellido',
        'ci',
        'telefono',
        'activo',
    ];

    /**
     * Los atributos que deben ocultarse para las serializaciones.
     * 
     */
    protected $hidden = [
        'password_hash',
        'token_reset_password',
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'token_expira' => 'datetime', // 
        'fecha_ultimo_acceso' => 'datetime', // 
    ];

    /**
     * Sobrescribe el método para obtener la contraseña.
     * Le dice a Laravel que tu columna de contraseña se llama 'password_hash'.
     * 
     */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    /**
     * Define la relación con Roles (CU04).
     * Un usuario tiene un Rol.
     */
    public function rol()
    {
        // 'rol_id' es la clave foránea en la tabla 'usuarios' 
        // 'rol_id' es la clave primaria en la tabla 'roles' 
        return $this->belongsTo(Rol::class, 'rol_id', 'rol_id');
    }
}