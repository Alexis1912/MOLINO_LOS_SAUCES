<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

    class DetalleProduccion extends Model
{
    protected $fillable = [
        'produccion_id',  // ← Agrega esto
        'producto_id',
        'cantidad',
        // ... otros campos que necesites
    ];
}

