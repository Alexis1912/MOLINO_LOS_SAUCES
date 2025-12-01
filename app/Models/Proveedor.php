<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proveedor extends Model
{
    use HasFactory, SoftDeletes;

    // Especifica el nombre de la tabla
    protected $table = 'proveedores';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'nombre',
        'nit',
        'telefono',
        'email',
        'direccion',
        'contacto',
        'telefono_contacto',
        'tipo',
        'observaciones',
        'estado'
    ];

    // Casts
    protected $casts = [
        'estado' => 'boolean',
        'deleted_at' => 'datetime'
    ];

    // Si no usas soft deletes, quita el trait y el cast
}