@extends('adminlte::page')

@section('title', 'Editar Producto')

@section('content_header')
    <h1>Editar Producto</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">

            <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Código -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="codigo">Código *</label>
                            <input type="text" name="codigo" 
                                   class="form-control @error('codigo') is-invalid @enderror"
                                   value="{{ old('codigo', $producto->codigo) }}" required>
                            @error('codigo')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Nombre -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nombre">Nombre *</label>
                            <input type="text" name="nombre"
                                   class="form-control @error('nombre') is-invalid @enderror"
                                   value="{{ old('nombre', $producto->nombre) }}" required>
                            @error('nombre')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Descripción -->
                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea name="descripcion"
                              class="form-control @error('descripcion') is-invalid @enderror"
                              rows="3">{{ old('descripcion', $producto->descripcion) }}</textarea>
                    @error('descripcion')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="row">
                    <!-- Categoría -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="categoria_id">Categoría *</label>
                            <select name="categoria_id" 
                                    class="form-control @error('categoria_id') is-invalid @enderror"
                                    required>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}"
                                        {{ $producto->categoria_id == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categoria_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Unidad de medida -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="unidad_medida">Unidad de Medida *</label>
                            <select name="unidad_medida"
                                    class="form-control @error('unidad_medida') is-invalid @enderror"
                                    required>
                                <option value="kg" {{ $producto->unidad_medida == 'kg' ? 'selected' : '' }}>Kilogramo (kg)</option>
                                <option value="quintal" {{ $producto->unidad_medida == 'quintal' ? 'selected' : '' }}>Quintal</option>
                                <option value="tonelada" {{ $producto->unidad_medida == 'tonelada' ? 'selected' : '' }}>Tonelada</option>
                                <option value="bolsa" {{ $producto->unidad_medida == 'bolsa' ? 'selected' : '' }}>Bolsa</option>
                                <option value="unidad" {{ $producto->unidad_medida == 'unidad' ? 'selected' : '' }}>Unidad</option>
                            </select>
                            @error('unidad_medida')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Precio compra -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="precio_compra">Precio de Compra (Bs.) *</label>
                            <input type="number" name="precio_compra" step="0.01"
                                   class="form-control @error('precio_compra') is-invalid @enderror"
                                   value="{{ old('precio_compra', $producto->precio_compra) }}" required>
                            @error('precio_compra')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Precio venta -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="precio_venta">Precio de Venta (Bs.) *</label>
                            <input type="number" name="precio_venta" step="0.01"
                                   class="form-control @error('precio_venta') is-invalid @enderror"
                                   value="{{ old('precio_venta', $producto->precio_venta) }}" required>
                            @error('precio_venta')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Stock -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="stock">Stock *</label>
                            <input type="number" name="stock"
                                   class="form-control @error('stock') is-invalid @enderror"
                                   value="{{ old('stock', $producto->stock) }}" required>
                            @error('stock')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Stock mínimo -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="stock_minimo">Stock Mínimo *</label>
                            <input type="number" name="stock_minimo"
                                   class="form-control @error('stock_minimo') is-invalid @enderror"
                                   value="{{ old('stock_minimo', $producto->stock_minimo) }}" required>
                            @error('stock_minimo')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Imagen -->
                <div class="form-group">
                    <label>Imagen Actual</label><br>
                    @if($producto->imagen)
                        <img src="{{ asset('storage/' . $producto->imagen) }}" 
                             alt="Imagen actual" width="150" class="mb-2">
                    @else
                        <p><em>No tiene imagen</em></p>
                    @endif
                </div>

                <div class="form-group">
                    <label for="imagen">Subir Nueva Imagen</label>
                    <input type="file" name="imagen"
                           class="form-control-file @error('imagen') is-invalid @enderror"
                           accept="image/*">
                    @error('imagen')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                    <small class="text-muted">Si subes una nueva imagen, reemplazará la anterior.</small>
                </div>

                <!-- Estado -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input"
                               id="estado" name="estado" value="1"
                               {{ old('estado', $producto->estado) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="estado">Activo</label>
                    </div>
                </div>

                <hr>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar Producto
                </button>

                <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Cancelar
                </a>

            </form>

        </div>
    </div>
@stop
