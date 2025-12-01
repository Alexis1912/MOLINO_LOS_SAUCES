<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produccion extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'fecha_produccion',
        'user_id',
        'lote',
        'observaciones',
        'estado',
        'costo_total'
    ];

    protected $casts = [
        'fecha_produccion' => 'date',
        'costo_total' => 'decimal:2',
    ];

    // Relación con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con detalles
    public function detalles()
    {
        return $this->hasMany(DetalleProduccion::class);
    }

    // Obtener solo materias primas
    public function materiasPrimas()
    {
        return $this->detalles()->where('tipo', 'materia_prima');
    }

    // Obtener solo productos terminados
    public function productosTerminados()
    {
        return $this->detalles()->where('tipo', 'producto_terminado');
    }

    // Generar código automático
    public static function generarCodigo()
    {
        $ultimo = self::latest()->first();
        $numero = $ultimo ? intval(substr($ultimo->codigo, 5)) + 1 : 1;
        return 'PROD-' . str_pad($numero, 6, '0', STR_PAD_LEFT);
    }
}