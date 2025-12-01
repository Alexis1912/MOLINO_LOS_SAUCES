@extends('adminlte::page')

@section('title', 'Detalle del Producto')

@section('content_header')
    <h1>Detalle del Producto</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

        <div class="row">
            <div class="col-md-4 text-center">
                @if($producto->imagen)
                    <img src="{{ asset('storage/' . $producto->imagen) }}" 
                         class="img-fluid img-thumbnail" alt="{{ $producto->nombre }}">
                @else
                    <i class="fas fa-box fa-5x text-muted"></i>
                @endif
            </div>

            <div class="col-md-8">
                <h3>{{ $producto->nombre }}</h3>
                <p><strong>Código:</strong> {{ $producto->codigo }}</p>
                <p><strong>Categoría:</strong> {{ $producto->categoria->nombre }}</p>
                <p><strong>Precio Compra:</strong> Bs. {{ number_format($producto->precio_compra, 2) }}</p>
                <p><strong>Precio Venta:</strong> Bs. {{ number_format($producto->precio_venta, 2) }}</p>
                <p><strong>Stock:</strong> {{ $producto->stock }} {{ $producto->unidad_medida }}</p>
                <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>
                <p><strong>Estado:</strong>
                    <span class="badge {{ $producto->estado ? 'badge-success' : 'badge-danger' }}">
                        {{ $producto->estado ? 'Activo' : 'Inactivo' }}
                    </span>
                </p>
            </div>
        </div>

        <hr>

        <a href="{{ route('productos.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
        <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Editar
        </a>

    </div>
</div>
@stop
