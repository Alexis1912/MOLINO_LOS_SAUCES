@extends('adminlte::page')

@section('title', 'Detalles del Proveedor')

@section('content_header')
    <h1>Detalles del Proveedor: {{ $proveedor->nombre }}</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Información del Proveedor</h3>
    </div>
    <div class="card-body">
        <p><strong>ID:</strong> {{ $proveedor->id }}</p>
        <p><strong>Nombre:</strong> {{ $proveedor->nombre }}</p>
        <p><strong>Teléfono:</strong> {{ $proveedor->telefono }}</p>
        <p><strong>Dirección:</strong> {{ $proveedor->direccion }}</p>
    </div>
    <div class="card-footer">
        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a la Lista
        </a>
    </div>
</div>
@endsection