@extends('adminlte::page')

@section('title', 'Editar Producto')

@section('content_header')
    <h1><i class="fas fa-edit"></i> Editar Producto: {{ $producto->nombre }}</h1>
@stop

@section('content')
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">Modificar Información del Producto</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Información Básica -->
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información Básica</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="codigo">Código <span class="text-danger">*</span></label>
                                    <input type="text" name="codigo" 
                                           class="form-control @error('codigo') is-invalid @enderror"
                                           value="{{ old('codigo', $producto->codigo) }}" required>
                                    @error('codigo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombre">Nombre <span class="text-danger">*</span></label>
                                    <input type="text" name="nombre"
                                           class="form-control @error('nombre') is-invalid @enderror"
                                           value="{{ old('nombre', $producto->nombre) }}" required>
                                    @error('nombre')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tipo">Tipo de Producto <span class="text-danger">*</span></label>
                                    <select name="tipo" 
                                            class="form-control @error('tipo') is-invalid @enderror" 
                                            id="tipoProducto" required>
                                        <option value="">-- Seleccione --</option>
                                        <option value="producto_terminado" 
                                            {{ old('tipo', $producto->tipo ?? 'producto_terminado') == 'producto_terminado' ? 'selected' : '' }}>
                                            Producto Terminado
                                        </option>
                                        <option value="materia_prima" 
                                            {{ old('tipo', $producto->tipo ?? '') == 'materia_prima' ? 'selected' : '' }}>
                                            Materia Prima / Insumo
                                        </option>
                                    </select>
                                    @error('tipo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        <strong>Producto Terminado:</strong> Listo para venta. 
                                        <strong>Materia Prima:</strong> Se usa en producción.
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="categoria_id">Categoría <span class="text-danger">*</span></label>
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

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="unidad_medida">Unidad de Medida <span class="text-danger">*</span></label>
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
                    </div>
                </div>

                <!-- Precios -->
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-dollar-sign"></i> Precios</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="precio_compra">Precio de Compra (Bs.) <span class="text-danger">*</span></label>
                                    <input type="number" name="precio_compra" step="0.01"
                                           class="form-control @error('precio_compra') is-invalid @enderror"
                                           value="{{ old('precio_compra', $producto->precio_compra) }}" required>
                                    @error('precio_compra')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="precio_venta">Precio de Venta (Bs.) <span class="text-danger">*</span></label>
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="precio_mayorista">Precio Mayorista (Bs.) <span class="text-danger">*</span></label>
                                    <input type="number" name="precio_mayorista" step="0.01"
                                           class="form-control @error('precio_mayorista') is-invalid @enderror"
                                           value="{{ old('precio_mayorista', $producto->precio_mayorista ?? 0) }}" required>
                                    @error('precio_mayorista')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Precio para ventas al por mayor</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="precio_minorista">Precio Minorista (Bs.) <span class="text-danger">*</span></label>
                                    <input type="number" name="precio_minorista" step="0.01"
                                           class="form-control @error('precio_minorista') is-invalid @enderror"
                                           value="{{ old('precio_minorista', $producto->precio_minorista ?? 0) }}" required>
                                    @error('precio_minorista')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Precio para ventas al por menor</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inventario -->
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-warehouse"></i> Inventario</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stock">Stock <span class="text-danger">*</span></label>
                                    <input type="number" name="stock"
                                           class="form-control @error('stock') is-invalid @enderror"
                                           value="{{ old('stock', $producto->stock) }}" required>
                                    @error('stock')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    @if($producto->stock < $producto->stock_minimo)
                                        <small class="text-danger">
                                            <i class="fas fa-exclamation-triangle"></i> 
                                            Stock por debajo del mínimo
                                        </small>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stock_minimo">Stock Mínimo <span class="text-danger">*</span></label>
                                    <input type="number" name="stock_minimo"
                                           class="form-control @error('stock_minimo') is-invalid @enderror"
                                           value="{{ old('stock_minimo', $producto->stock_minimo) }}" required>
                                    @error('stock_minimo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Imagen y Estado -->
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-image"></i> Imagen y Estado</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Imagen Actual</label><br>
                                    @if($producto->imagen)
                                        <img src="{{ asset('storage/' . $producto->imagen) }}" 
                                             alt="Imagen actual" 
                                             class="img-thumbnail mb-2" 
                                             style="max-width: 200px;">
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> No tiene imagen
                                        </div>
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
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input"
                                               id="estado" name="estado" value="1"
                                               {{ old('estado', $producto->estado) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="estado">
                                            <strong>Producto Activo</strong>
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        Si está desactivado, no aparecerá en ventas ni producción
                                    </small>
                                </div>

                                <div class="alert alert-warning mt-3">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>Última actualización:</strong> {{ $producto->updated_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-warning btn-lg">
                            <i class="fas fa-save"></i> Actualizar Producto
                        </button>
                        <a href="{{ route('productos.index') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </a>
                        <a href="{{ route('productos.show', $producto->id) }}" class="btn btn-info btn-lg">
                            <i class="fas fa-eye"></i> Ver Detalles
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@stop

@section('css')
    <style>
        .card-header.bg-light {
            background-color: #f8f9fa !important;
            border-bottom: 2px solid #dee2e6;
        }
        
        .img-thumbnail {
            border: 2px solid #dee2e6;
        }
    </style>
@stop

@section('js')
<script>
    // Resaltar el campo de tipo cuando cambia
    document.getElementById('tipoProducto').addEventListener('change', function() {
        const tipo = this.value;
        const parent = this.closest('.form-group');
        
        parent.classList.remove('border', 'border-warning', 'border-success', 'p-2', 'rounded');
        
        if (tipo === 'materia_prima') {
            parent.classList.add('border', 'border-warning', 'p-2', 'rounded');
        } else if (tipo === 'producto_terminado') {
            parent.classList.add('border', 'border-success', 'p-2', 'rounded');
        }
    });

    // Trigger al cargar si ya tiene un tipo
    window.addEventListener('load', function() {
        const tipoSelect = document.getElementById('tipoProducto');
        if (tipoSelect.value) {
            tipoSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@stop