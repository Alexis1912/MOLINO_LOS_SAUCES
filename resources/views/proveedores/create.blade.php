@extends('adminlte::page')

@section('title', 'Crear Proveedor')

@section('content_header')
    <h1>Registrar Proveedor</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('proveedores.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" class="form-control" required value="{{ old('nombre') }}">
                @error('nombre') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="text" name="telefono" class="form-control" required value="{{ old('telefono') }}">
                @error('telefono') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="direccion">Dirección</label>
                <input type="text" name="direccion" class="form-control" required value="{{ old('direccion') }}">
                @error('direccion') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Guardar
            </button>
            <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Cancelar
            </a>
        </form>
    </div>
</div>
@endsection