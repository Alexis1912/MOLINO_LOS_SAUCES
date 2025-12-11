<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('usuario', 'detalles')->latest()->paginate(10);
        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        $productos = Producto::where('estado', true)->where('stock', '>', 0)->get();
        return view('ventas.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente' => 'nullable|string|max:255',
            'nit' => 'nullable|string|max:20',
            'tipo_venta' => 'required|in:minorista,mayorista',
            'productos' => 'required|array',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            // Crear la venta
            $venta = Venta::create([
                'cliente' => $request->cliente ?? '',
                'nit' => $request->nit,
                'tipo_venta' => $request->tipo_venta,
                'subtotal' => 0,
                'descuento' => $request->descuento ?? 0,
                'total' => 0,
                'estado' => 'completada',
                'usuario_id' => auth()->id(),
                'observaciones' => $request->observaciones,
            ]);

            $subtotal = 0;

            // Crear los detalles
            foreach ($request->productos as $item) {
                $producto = Producto::findOrFail($item['id']);
                
                // Verificar stock
                if ($producto->stock < $item['cantidad']) {
                    throw new \Exception("Stock insuficiente para: {$producto->nombre}");
                }

                // Obtener precio según tipo de venta
                $precio = $request->tipo_venta === 'mayorista' 
                    ? ($producto->precio_mayorista ?? 0) 
                    : ($producto->precio_minorista ?? 0);

                // Validar que el precio no sea 0
                if ($precio <= 0) {
                    throw new \Exception("El producto {$producto->nombre} no tiene precio configurado para venta {$request->tipo_venta}");
                }

                $subtotalDetalle = $precio * $item['cantidad'];

                $venta->detalles()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotalDetalle,
                ]);

                // Reducir stock
                $producto->decrement('stock', $item['cantidad']);

                $subtotal += $subtotalDetalle;
            }

            // Actualizar totales
            $descuento = $request->descuento ?? 0;
            $total = $subtotal - $descuento;

            $venta->update([
                'subtotal' => $subtotal,
                'total' => $total,
            ]);

            DB::commit();

            return redirect()->route('ventas.show', $venta->id)
                ->with('success', 'Venta registrada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error al registrar la venta: ' . $e->getMessage());
        }
    }

    public function show(Venta $venta)
    {
        $venta->load('detalles.producto', 'usuario');
        return view('ventas.show', compact('venta'));
    }

    public function edit(Venta $venta)
    {
        $productos = Producto::where('estado', true)->get();
        $venta->load('detalles.producto', 'usuario');
        return view('ventas.edit', compact('venta', 'productos'));
    }

    public function update(Request $request, Venta $venta)
    {
        $request->validate([
            'cliente' => 'nullable|string|max:255',
            'nit' => 'nullable|string|max:20',
            'tipo_venta' => 'required|in:minorista,mayorista',
            'observaciones' => 'nullable|string',
        ]);

        $venta->update([
            'cliente' => $request->cliente ?? 'Cliente General',
            'nit' => $request->nit,
            'tipo_venta' => $request->tipo_venta,
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('ventas.show', $venta->id)
            ->with('success', 'Venta actualizada exitosamente');
    }

    public function destroy(Venta $venta)
    {
        DB::beginTransaction();
        try {
            // Restaurar stock
            foreach ($venta->detalles as $detalle) {
                $detalle->producto->increment('stock', $detalle->cantidad);
            }

            $venta->update(['estado' => 'cancelada']);

            DB::commit();
            return redirect()->route('ventas.index')
                ->with('success', 'Venta cancelada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al cancelar la venta');
        }
    }
}