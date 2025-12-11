@extends('adminlte::page')

@section('title', 'Ventas')

@section('content_header')
    <h1>Lista de Ventas</h1>
@stop

@section('content')
<div class="container-fluid">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <a href="{{ route('ventas.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Nueva Venta
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cliente</th>
                        <th>NIT</th>
                        <th>Tipo Venta</th>
                        <th>Subtotal</th>
                        <th>Descuento</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Usuario</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ventas as $venta)
                    <tr>
                        <td>{{ $venta->codigo_venta }}</td>
                        <td>{{ $venta->cliente }}</td>
                        <td>{{ $venta->nit ?? 'N/A' }}</td>
                        <td>{{ ucfirst($venta->tipo_venta) }}</td>
                        <td>Bs. {{ number_format($venta->subtotal, 2) }}</td>
                        <td>Bs. {{ number_format($venta->descuento, 2) }}</td>
                        <td><strong>Bs. {{ number_format($venta->total, 2) }}</strong></td>
                        <td>
                            @if($venta->estado == 'completada')
                                <span class="badge badge-success">Completada</span>
                            @elseif($venta->estado == 'pendiente')
                                <span class="badge badge-warning">Pendiente</span>
                            @else
                                <span class="badge badge-danger">Cancelada</span>
                            @endif
                        </td>
                        <td>{{ $venta->usuario->name ?? 'N/A' }}</td>
                        <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                        <td class="d-flex">
                            <a href="{{ route('ventas.show', $venta) }}" class="btn btn-info btn-sm mr-1">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                            <a href="{{ route('ventas.edit', $venta) }}" class="btn btn-warning btn-sm mr-1">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <form action="{{ route('ventas.destroy', $venta) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta venta?')">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center">
                            <p class="text-muted mt-3 mb-3">
                                No hay ventas registradas<br>
                                <small>¡Empieza registrando tu primera venta!</small>
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection