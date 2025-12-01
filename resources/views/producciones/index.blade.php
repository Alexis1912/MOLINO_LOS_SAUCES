@extends('adminlte::page')

@section('title', 'Producción')

@section('content_header')
    <h1>Gestión de Producción</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <a href="{{ route('producciones.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nueva Producción
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <!-- Filtros -->
            <form action="{{ route('producciones.index') }}" method="GET" class="mb-3">
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" name="buscar" class="form-control" 
                               placeholder="Buscar por código o lote..." 
                               value="{{ request('buscar') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="estado" class="form-control">
                            <option value="">Todos los estados</option>
                            <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>
                                En Proceso
                            </option>
                            <option value="finalizado" {{ request('estado') == 'finalizado' ? 'selected' : '' }}>
                                Finalizado
                            </option>
                            <option value="cancelado" {{ request('estado') == 'cancelado' ? 'selected' : '' }}>
                                Cancelado
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="fecha_inicio" class="form-control" 
                               value="{{ request('fecha_inicio') }}" placeholder="Fecha inicio">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="fecha_fin" class="form-control" 
                               value="{{ request('fecha_fin') }}" placeholder="Fecha fin">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        <a href="{{ route('producciones.index') }}" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Limpiar
                        </a>
                    </div>
                </div>
            </form>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Fecha</th>
                            <th>Lote</th>
                            <th>Responsable</th>
                            <th>Costo Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($producciones as $produccion)
                            <tr>
                                <td>{{ $produccion->codigo }}</td>
                                <td>{{ $produccion->fecha_produccion->format('d/m/Y') }}</td>
                                <td>{{ $produccion->lote ?? '-' }}</td>
                                <td>{{ $produccion->user->name }}</td>
                                <td>Bs. {{ number_format($produccion->costo_total, 2) }}</td>
                                <td>
                                    @if($produccion->estado == 'en_proceso')
                                        <span class="badge badge-warning">En Proceso</span>
                                    @elseif($produccion->estado == 'finalizado')
                                        <span class="badge badge-success">Finalizado</span>
                                    @else
                                        <span class="badge badge-danger">Cancelado</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('producciones.show', $produccion) }}" 
                                       class="btn btn-info btn-sm" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($produccion->estado != 'finalizado')
                                        <a href="{{ route('producciones.edit', $produccion) }}" 
                                           class="btn btn-warning btn-sm" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        @if($produccion->estado == 'en_proceso')
                                            <form action="{{ route('producciones.finalizar', $produccion) }}" 
                                                  method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm" 
                                                        title="Finalizar"
                                                        onclick="return confirm('¿Finalizar esta producción?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('producciones.destroy', $produccion) }}" 
                                              method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" 
                                                    title="Eliminar"
                                                    onclick="return confirm('¿Eliminar esta producción?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No hay registros de producción</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $producciones->links() }}
            </div>
        </div>
    </div>
@stop