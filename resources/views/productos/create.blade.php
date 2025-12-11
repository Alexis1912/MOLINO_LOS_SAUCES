@extends('adminlte::page')

@section('title', 'Nuevo Producto')

@section('content_header')
    <h1><i class="fas fa-plus-circle"></i> Nuevo Producto</h1>
@stop

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Información del Producto</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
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
                                           value="{{ old('codigo') }}" 
                                           placeholder="Ej: PROD-001" required>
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
                                           value="{{ old('nombre') }}" 
                                           placeholder="Ej: Arroz Blanco" required>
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
                                      rows="3" 
                                      placeholder="Descripción detallada del producto...">{{ old('descripcion') }}</textarea>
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
                                        <option value="producto_terminado" {{ old('tipo') == 'producto_terminado' ? 'selected' : '' }}>
                                            Producto Terminado
                                        </option>
                                        <option value="materia_prima" {{ old('tipo') == 'materia_prima' ? 'selected' : '' }}>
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
                                        <option value="">Seleccione una categoría</option>
                                        @foreach($categorias as $categoria)
                                            <option value="{{ $categoria->id }}" 
                                                {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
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
                                        <option value="kg" {{ old('unidad_medida') == 'kg' ? 'selected' : '' }}>Kilogramo (kg)</option>
                                        <option value="quintal" {{ old('unidad_medida') == 'quintal' ? 'selected' : '' }}>Quintal</option>
                                        <option value="tonelada" {{ old('unidad_medida') == 'tonelada' ? 'selected' : '' }}>Tonelada</option>
                                        <option value="bolsa" {{ old('unidad_medida') == 'bolsa' ? 'selected' : '' }}>Bolsa</option>
                                        <option value="unidad" {{ old('unidad_medida') == 'unidad' ? 'selected' : '' }}>Unidad</option>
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
                                           value="{{ old('precio_compra') }}" 
                                           placeholder="0.00" required>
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
                                           value="{{ old('precio_venta') }}" 
                                           placeholder="0.00" required>
                                    @error('precio_venta')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Debe ser mayor o igual al precio de compra</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="precio_mayorista">Precio Mayorista (Bs.) <span class="text-danger">*</span></label>
                                    <input type="number" name="precio_mayorista" step="0.01" 
                                           class="form-control @error('precio_mayorista') is-invalid @enderror" 
                                           value="{{ old('precio_mayorista') }}" 
                                           placeholder="0.00" required>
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
                                           value="{{ old('precio_minorista') }}" 
                                           placeholder="0.00" required>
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
                                    <label for="stock">Stock Inicial <span class="text-danger">*</span></label>
                                    <input type="number" name="stock" 
                                           class="form-control @error('stock') is-invalid @enderror" 
                                           value="{{ old('stock', 0) }}" 
                                           placeholder="0" required>
                                    @error('stock')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stock_minimo">Stock Mínimo <span class="text-danger">*</span></label>
                                    <input type="number" name="stock_minimo" 
                                           class="form-control @error('stock_minimo') is-invalid @enderror" 
                                           value="{{ old('stock_minimo', 10) }}" 
                                           placeholder="10" required>
                                    @error('stock_minimo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Alerta cuando el stock llegue a este nivel</small>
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
                        <div class="form-group">
                            <label for="imagen">Imagen del Producto</label>
                            <input type="file" name="imagen" 
                                   class="form-control-file @error('imagen') is-invalid @enderror" 
                                   accept="image/*">
                            @error('imagen')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <small class="text-muted">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB</small>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" 
                                       id="estado" name="estado" value="1" 
                                       {{ old('estado', true) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="estado">
                                    <strong>Producto Activo</strong>
                                </label>
                            </div>
                            <small class="text-muted">Si está desactivado, no aparecerá en ventas ni producción</small>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Guardar Producto
                        </button>
                        <a href="{{ route('productos.index') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-arrow-left"></i> Cancelar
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
</script>
@stop