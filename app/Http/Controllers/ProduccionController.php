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

        if ($request->has('estado') && $request->estado != '') {
            $query->where('estado', $request->estado);
        }

        if ($request->has('fecha_inicio') && $request->fecha_inicio != '') {
            $query->whereDate('fecha_produccion', '>=', $request->fecha_inicio);
        }

        if ($request->has('fecha_fin') && $request->fecha_fin != '') {
            $query->whereDate('fecha_produccion', '<=', $request->fecha_fin);
        }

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

        $materiasPrimas = Producto::where('estado', true)
            ->whereHas('categoria', function ($q) {
                $q->where('nombre', 'Materia Prima');
            })
            ->get();

        $productosTerminados = Producto::where('estado', true)
            ->whereHas('categoria', function ($q) {
                $q->where('nombre', 'Producto Terminado');
            })
            ->get();

        $ultimaProduccion = Produccion::whereDate('created_at', today())->count();
        $codigo = 'PROD-' . date('Ymd') . '-' . str_pad($ultimaProduccion + 1, 4, '0', STR_PAD_LEFT);

        return view('producciones.create', compact(
            'materiasPrimas',
            'productosTerminados',
            'codigo'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:50|unique:producciones',
            'fecha_produccion' => 'required|date',
            'lote' => 'nullable|string|max:50',
            'observaciones' => 'nullable|string',

            'materias_primas' => 'nullable|array',
            'materias_primas.*.producto_id' => 'required_with:materias_primas|exists:productos,id',
            'materias_primas.*.cantidad' => 'required_with:materias_primas|numeric|min:0.01',

            'productos_terminados' => 'nullable|array',
            'productos_terminados.*.producto_id' => 'required_with:productos_terminados|exists:productos,id',
            'productos_terminados.*.cantidad' => 'required_with:productos_terminados|numeric|min:0.01',
        ]);

        if (empty($request->materias_primas) && empty($request->productos_terminados)) {
            return back()->withInput()->withErrors(['error' => 'Debe agregar al menos una materia prima o un producto terminado.']);
        }

        DB::beginTransaction();

        try {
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

            if (!empty($request->materias_primas)) {
                foreach ($request->materias_primas as $item) {

                    $producto = Producto::findOrFail($item['producto_id']);

                    if ($producto->stock < $item['cantidad']) {
                        throw new \Exception("Stock insuficiente del producto: {$producto->nombre}");
                    }

                    $costoUnitario = $producto->precio_compra ?? 0;
                    $costoTotalItem = $costoUnitario * $item['cantidad'];
                    $costoTotal += $costoTotalItem;

                    DetalleProduccion::create([
                        'produccion_id' => $produccion->id,
                        'producto_id' => $producto->id,
                        'tipo' => 'materia_prima',
                        'cantidad' => $item['cantidad'],
                        'costo_unitario' => $costoUnitario,
                        'costo_total' => $costoTotalItem
                    ]);

                    $producto->decrement('stock', $item['cantidad']);
                }
            }

            if (!empty($request->productos_terminados)) {
                foreach ($request->productos_terminados as $item) {

                    $producto = Producto::findOrFail($item['producto_id']);

                    DetalleProduccion::create([
                        'produccion_id' => $produccion->id,
                        'producto_id' => $producto->id,
                        'tipo' => 'producto_terminado',
                        'cantidad' => $item['cantidad'],
                        'costo_unitario' => 0,
                        'costo_total' => 0
                    ]);

                    $producto->increment('stock', $item['cantidad']);
                }
            }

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

        $materiasPrimas = Producto::where('estado', true)
            ->whereHas('categoria', function ($q) {
                $q->where('nombre', 'Materia Prima');
            })
            ->get();

        $productosTerminados = Producto::where('estado', true)
            ->whereHas('categoria', function ($q) {
                $q->where('nombre', 'Producto Terminado');
            })
            ->get();

        $produccion->load('detalles.producto');

        return view('producciones.edit', compact('produccion', 'materiasPrimas', 'productosTerminados'));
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

            foreach ($produccion->detalles as $detalle) {

                if ($detalle->tipo == 'materia_prima') {
                    $detalle->producto->increment('stock', $detalle->cantidad);
                }

                if ($detalle->tipo == 'producto_terminado') {
                    $detalle->producto->decrement('stock', $detalle->cantidad);
                }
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

    public function finalizar(Produccion $produccion)
    {
        if ($produccion->estado == 'finalizado') {
            return back()->with('error', 'Esta producción ya está finalizada.');
        }

        $produccion->update(['estado' => 'finalizado']);

        return back()->with('success', 'Producción finalizada exitosamente.');
    }
}
