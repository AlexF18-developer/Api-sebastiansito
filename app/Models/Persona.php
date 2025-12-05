<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Persona extends Model
{
    // 🔑 Configuración para usar UUID como clave primaria (string)
    public $incrementing = false; // Desactiva autoincremento
    protected $keyType = 'string'; // El tipo de clave es string (para el UUID)
    
    // 🛡️ Campos que se pueden asignar masivamente (Mass Assignment)
    protected $fillable = [
        'name', 'lastname', 'dni', 'email', 'address'
    ];
 
    /**
     * Define la clave que Laravel debe usar para las búsquedas en rutas.
     * Al devolver 'dni', el Route Model Binding buscará por DNI en lugar del ID (UUID).
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'dni';
    }

    /**
     * Boot the model.
     * Genera el UUID automáticamente al crear un nuevo registro.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Asigna un nuevo UUID si el campo 'id' está vacío
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }
}