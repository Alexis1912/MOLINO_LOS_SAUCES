<?php

namespace App\Http\Controllers;

use App\Models\Produccion;
use App\Models\DetalleProduccion;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProduccionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Produccion::with(['user', 'detalles']);

        // Filtro por estado
        if ($request->has('estado') && $request->estado != '') {
            $query->where('estado', $request->estado);
        }

        // Filtro por fecha
        if ($request->has('fecha_inicio') && $request->fecha_inicio != '') {
            $query->whereDate('fecha_produccion', '>=', $request->fecha_inicio);
        }

        if ($request->has('fecha_fin') && $request->fecha_fin != '') {
            $query->whereDate('fecha_produccion', '<=', $request->fecha_fin);
        }

        // Búsqueda por código o lote
        if ($request->has('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('codigo', 'like', "%{$buscar}%")
                  ->orWhere('lote', 'like', "%{$buscar}%");
            });
        }

        $producciones = $query->latest()->paginate(10);

        return view('producciones.index', compact('producciones'));
    }

    public function create()
    {
        $codigo = Produccion::generarCodigo();
        $productos = Producto::where('estado', 1)->get();
        
        return view('producciones.create', compact('codigo', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:50|unique:produccions',
            'fecha_produccion' => 'required|date',
            'lote' => 'nullable|string|max:50',
            'observaciones' => 'nullable|string',
            
            // Materias primas
            'materias_primas' => 'required|array|min:1',
            'materias_primas.*.producto_id' => 'required|exists:productos,id',
            'materias_primas.*.cantidad' => 'required|numeric|min:0.01',
            
            // Productos terminados
            'productos_terminados' => 'required|array|min:1',
            'productos_terminados.*.producto_id' => 'required|exists:productos,id',
            'productos_terminados.*.cantidad' => 'required|numeric|min:0.01',
        ]);

        DB::beginTransaction();

        try {
            // Crear la producción
            $produccion = Produccion::create([
                'codigo' => $request->codigo,
                'fecha_produccion' => $request->fecha_produccion,
                'user_id' => Auth::id(),
                'lote' => $request->lote,
                'observaciones' => $request->observaciones,
                'estado' => 'en_proceso',
                'costo_total' => 0
            ]);

            $costoTotal = 0;

            // Procesar materias primas (descontar del stock)
            foreach ($request->materias_primas as $item) {
                $producto = Producto::findOrFail($item['producto_id']);
                
                // Verificar stock disponible
                if ($producto->stock < $item['cantidad']) {
                    throw new \Exception("Stock insuficiente del producto: {$producto->nombre}");
                }

                $costoUnitario = $producto->precio_compra;
                $costoTotalItem = $costoUnitario * $item['cantidad'];
                $costoTotal += $costoTotalItem;

                // Registrar detalle
                DetalleProduccion::create([
                    'produccion_id' => $produccion->id,
                    'producto_id' => $producto->id,
                    'tipo' => 'materia_prima',
                    'cantidad' => $item['cantidad'],
                    'costo_unitario' => $costoUnitario,
                    'costo_total' => $costoTotalItem
                ]);

                // Descontar del stock
                $producto->decrement('stock', $item['cantidad']);
            }

            // Procesar productos terminados (incrementar el stock)
            foreach ($request->productos_terminados as $item) {
                $producto = Producto::findOrFail($item['producto_id']);

                // Registrar detalle
                DetalleProduccion::create([
                    'produccion_id' => $produccion->id,
                    'producto_id' => $producto->id,
                    'tipo' => 'producto_terminado',
                    'cantidad' => $item['cantidad'],
                    'costo_unitario' => 0,
                    'costo_total' => 0
                ]);

                // Incrementar el stock
                $producto->increment('stock', $item['cantidad']);
            }

            // Actualizar costo total de la producción
            $produccion->update(['costo_total' => $costoTotal]);

            DB::commit();

            return redirect()->route('producciones.index')
                ->with('success', 'Producción registrada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Produccion $produccion)
    {
        $produccion->load(['user', 'detalles.producto']);
        return view('producciones.show', compact('produccion'));
    }

    public function edit(Produccion $produccion)
    {
        if ($produccion->estado == 'finalizado') {
            return back()->with('error', 'No se puede editar una producción finalizada.');
        }

        $productos = Producto::where('estado', 1)->get();
        return view('producciones.edit', compact('produccion', 'productos'));
    }

    public function update(Request $request, Produccion $produccion)
    {
        if ($produccion->estado == 'finalizado') {
            return back()->with('error', 'No se puede editar una producción finalizada.');
        }

        $request->validate([
            'fecha_produccion' => 'required|date',
            'lote' => 'nullable|string|max:50',
            'observaciones' => 'nullable|string',
            'estado' => 'required|in:en_proceso,finalizado,cancelado'
        ]);

        $produccion->update($request->only(['fecha_produccion', 'lote', 'observaciones', 'estado']));

        return redirect()->route('producciones.index')
            ->with('success', 'Producción actualizada exitosamente.');
    }

    public function destroy(Produccion $produccion)
    {
        if ($produccion->estado == 'finalizado') {
            return back()->with('error', 'No se puede eliminar una producción finalizada.');
        }

        DB::beginTransaction();

        try {
            // Revertir los cambios en el stock
            foreach ($produccion->materiasPrimas as $detalle) {
                $detalle->producto->increment('stock', $detalle->cantidad);
            }

            foreach ($produccion->productosTerminados as $detalle) {
                $detalle->producto->decrement('stock', $detalle->cantidad);
            }

            $produccion->delete();

            DB::commit();

            return redirect()->route('producciones.index')
                ->with('success', 'Producción eliminada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al eliminar la producción: ' . $e->getMessage());
        }
    }

    // Finalizar producción
    public function finalizar(Produccion $produccion)
    {
        if ($produccion->estado == 'finalizado') {
            return back()->with('error', 'Esta producción ya está finalizada.');
        }

        $produccion->update(['estado' => 'finalizado']);

        return back()->with('success', 'Producción finalizada exitosamente.');
    }
}