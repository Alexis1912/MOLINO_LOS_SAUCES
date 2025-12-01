@extends('adminlte::page')

@section('title', 'Detalle de Producción')

@section('content_header')
    <h1>Detalle de Producción
        @if($produccion->observaciones)
            <div class="alert alert-info">
                <strong>Observaciones:</strong> {{ $produccion->observaciones }}
            </div>
        @endif

        <hr>

        <!-- MATERIAS PRIMAS UTILIZADAS -->
        <h4 class="text-secondary">Materias Primas / Insumos Utilizados</h4>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="bg-secondary">
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Costo Unitario</th>
                        <th>Costo Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produccion->materiasPrimas as $detalle)
                        <tr>
                            <td>{{ $detalle->producto->nombre }}</td>
                            <td>{{ $detalle->cantidad }} {{ $detalle->producto->unidad_medida }}</td>
                            <td>Bs. {{ number_format($detalle->costo_unitario, 2) }}</td>
                            <td>Bs. {{ number_format($detalle->costo_total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No hay materias primas registradas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <hr>

        <!-- PRODUCTOS TERMINADOS -->
        <h4 class="text-success">Productos Terminados / Resultado</h4>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="bg-success">
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad Producida</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produccion->productosTerminados as $detalle)
                        <tr>
                            <td>{{ $detalle->producto->nombre }}</td>
                            <td>{{ $detalle->cantidad }} {{ $detalle->producto->unidad_medida }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center">No hay productos terminados registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <hr>

        <div class="mt-4">
            @if($produccion->estado != 'finalizado')
                <a href="{{ route('producciones.edit', $produccion) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
            @endif
            <a href="{{ route('producciones.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>