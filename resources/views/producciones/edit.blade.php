@extends('adminlte::page')

@section('title', 'Editar Producción')

@section('content_header')
    <h1>Editar Producción</h1>
@stop

@section('content')

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Error:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('producciones.update', $produccion) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card">
        <div class="card-body">

            <div class="form-group">
                <label>Código</label>
                <input type="text" value="{{ $produccion->codigo }}" class="form-control" disabled>
            </div>

            <div class="form-group">
                <label>Fecha de Producción</label>
                <input type="date" name="fecha_produccion" value="{{ $produccion->fecha_produccion }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Lote</label>
                <input type="text" name="lote" value="{{ $produccion->lote }}" class="form-control">
            </div>

            <div class="form-group">
                <label>Estado</label>
                <select name="estado" class="form-control">
                    <option value="en_proceso" {{ $produccion->estado=='en_proceso'?'selected':'' }}>En proceso</option>
                    <option value="finalizado" {{ $produccion->estado=='finalizado'?'selected':'' }}>Finalizado</option>
                    <option value="cancelado" {{ $produccion->estado=='cancelado'?'selected':'' }}>Cancelado</option>
                </select>
            </div>

            <h4>Materias Primas</h4>
            <table class="table">
                <thead>
                    <tr><th>Producto</th><th>Cantidad</th></tr>
                </thead>
                <tbody>
                    @foreach($produccion->detalles->where('tipo','materia_prima') as $d)
                        <tr>
                            <td>{{ $d->producto->nombre }}</td>
                            <td>{{ $d->cantidad }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h4>Productos Terminados</h4>
            <table class="table">
                <thead>
                    <tr><th>Producto</th><th>Cantidad</th></tr>
                </thead>
                <tbody>
                    @foreach($produccion->detalles->where('tipo','producto_terminado') as $d)
                        <tr>
                            <td>{{ $d->producto->nombre }}</td>
                            <td>{{ $d->cantidad }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="form-group">
                <label>Observaciones</label>
                <textarea name="observaciones" class="form-control">{{ $produccion->observaciones }}</textarea>
            </div>

            <button class="btn btn-primary">Actualizar</button>

        </div>
    </div>

</form>

@stop
