@extends('adminlte::page')

@section('title', 'Detalle de Venta')

@section('content_header')
    <h1>Detalle de Venta</h1>
@stop

@section('content')
<div class="container-fluid">
    
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header bg-primary">
            <h3 class="card-title">
                <i class="fas fa-file-invoice"></i>
                <strong>Código:</strong> {{ $venta->codigo_venta }} 
            </h3>
            <div class="card-tools">
                @if($venta->estado == 'completada')
                    <span class="badge badge-success">Completada</span>
                @elseif($venta->estado == 'pendiente')
                    <span class="badge badge-warning">Pendiente</span>
                @else
                    <span class="badge badge-danger">Cancelada</span>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-user"></i> Información del Cliente</h5>
                    <table class="table table-sm table-bordered">
                        <tr>
                            <th style="width: 180px;">Cliente:</th>
                            <td>{{ $venta->cliente }}</td>
                        </tr>
                        <tr>
                            <th>NIT/CI:</th>
                            <td>{{ $venta->nit ?? 'No especificado' }}</td>
                        </tr>
                        <tr>
                            <th>Tipo de Venta:</th>
                            <td>
                                @if($venta->tipo_venta == 'minorista')
                                    <span class="badge badge-info">Minorista</span>
                                @else
                                    <span class="badge badge-primary">Mayorista</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Registrado por:</th>
                            <td>{{ $venta->usuario->name ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5><i class="fas fa-calendar"></i> Información de la Venta</h5>
                    <table class="table table-sm table-bordered">
                        <tr>
                            <th style="width: 180px;">Fecha de registro:</th>
                            <td>{{ $venta->created_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Última actualización:</th>
                            <td>{{ $venta->updated_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Estado:</th>
                            <td>
                                @if($venta->estado == 'completada')
                                    <span class="badge badge-success">Completada</span>
                                @elseif($venta->estado == 'pendiente')
                                    <span class="badge badge-warning">Pendiente</span>
                                @else
                                    <span class="badge badge-danger">Cancelada</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($venta->detalles && $venta->detalles->count() > 0)
            <h5 class="mt-4"><i class="fas fa-shopping-cart"></i> Productos de la Venta</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Producto</th>
                            <th class="text-center">Cantidad</th>
                            <th class="text-right">Precio Unit.</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($venta->detalles as $index => $detalle)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($detalle->producto)
                                    {{ $detalle->producto->nombre }}
                                @else
                                    <span class="text-muted">Producto eliminado (ID: {{ $detalle->producto_id }})</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $detalle->cantidad }}</td>
                            <td class="text-right">Bs. {{ number_format($detalle->precio_unitario, 2) }}</td>
                            <td class="text-right">Bs. {{ number_format($detalle->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="alert alert-warning mt-3">
                <i class="fas fa-exclamation-triangle"></i> No hay productos registrados en esta venta.
            </div>
            @endif

            <div class="row mt-4">
                <div class="col-md-8">
                    @if($venta->observaciones)
                    <div class="card">
                        <div class="card-header bg-info">
                            <h5 class="card-title mb-0"><i class="fas fa-comment"></i> Observaciones</h5>
                        </div>
                        <div class="card-body">
                            {{ $venta->observaciones }}
                        </div>
                    </div>
                    @endif
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-success">
                            <h5 class="card-title mb-0"><i class="fas fa-calculator"></i> Resumen</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm mb-0">
                                <tr>
                                    <th>Subtotal:</th>
                                    <td class="text-right">Bs. {{ number_format($venta->subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Descuento:</th>
                                    <td class="text-right text-danger">- Bs. {{ number_format($venta->descuento, 2) }}</td>
                                </tr>
                                <tr class="bg-light">
                                    <th><strong>TOTAL:</strong></th>
                                    <th class="text-right text-success">
                                        <h4 class="mb-0">Bs. {{ number_format($venta->total, 2) }}</h4>
                                    </th>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                @if($venta->estado != 'cancelada')
                <a href="{{ route('ventas.edit', $venta->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
                
                <form action="{{ route('ventas.destroy', $venta->id) }}" method="POST" style="display: inline;" 
                      onsubmit="return confirm('¿Estás seguro de cancelar esta venta? Se restaurará el stock de los productos.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-ban"></i> Cancelar Venta
                    </button>
                </form>
                @else
                <div class="alert alert-danger">
                    <i class="fas fa-info-circle"></i> Esta venta ha sido cancelada y no se puede modificar.
                </div>
                @endif
                
                <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver al Listado
                </a>

                <button class="btn btn-info" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimir
                </button>
            </div>
        </div>
    </div>
</div>

@push('css')
<style>
    @media print {
        .btn, .card-tools, .alert { display: none; }
    }
</style>
@endpush
@endsection