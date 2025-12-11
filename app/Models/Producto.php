<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

   protected $fillable = [
    'codigo',
    'nombre',
    'descripcion',
    'categoria_id',
    'tipo', // ← AGREGAR ESTO
    'unidad_medida',
    'precio_compra',
    'precio_venta',
    'precio_mayorista',
    'precio_minorista',
    'stock',
    'stock_minimo',
    'imagen',
    'estado'
];

    protected $casts = [
        'estado' => 'boolean',
        'precio_compra' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'precio_mayorista' => 'decimal:2',
        'precio_minorista' => 'decimal:2',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function getStockBajoAttribute()
    {
        return $this->stock <= $this->stock_minimo;
    }

    public function getMargenGananciaAttribute()
    {
        if ($this->precio_compra > 0) {
            return (($this->precio_venta - $this->precio_compra) / $this->precio_compra) * 100;
        }
        return 0;
    }
    
    public function detallesVentas()
    {
        return $this->hasMany(DetalleVenta::class);
    }
}