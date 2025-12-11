<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_venta',
        'cliente',
        'nit',
        'tipo_venta',
        'subtotal',
        'descuento',
        'total',
        'estado',
        'usuario_id',
        'observaciones'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    // Generar código automático
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($venta) {
            if (!$venta->codigo_venta) {
                $ultimaVenta = self::whereDate('created_at', today())->count();
                $venta->codigo_venta = 'V-' . date('Ymd') . '-' . str_pad($ultimaVenta + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    // Scope para ventas del día
    public function scopeHoy($query)
    {
        return $query->whereDate('created_at', today());
    }

    // Scope para ventas completadas
    public function scopeCompletadas($query)
    {
        return $query->where('estado', 'completada');
    }
}