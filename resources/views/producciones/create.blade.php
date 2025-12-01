@extends('adminlte::page')

@section('title', 'Nueva Producción')

@section('content_header')
    <h1>Registrar Nueva Producción</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('producciones.store') }}" method="POST" id="formProduccion">
                @csrf
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="codigo">Código *</label>
                            <input type="text" name="codigo" class="form-control" 
                                   value="{{ $codigo }}" readonly>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="fecha_produccion">Fecha de Producción *</label>
                            <input type="date" name="fecha_produccion" 
                                   class="form-control @error('fecha_produccion') is-invalid @enderror" 
                                   value="{{ old('fecha_produccion', date('Y-m-d')) }}" required>
                            @error('fecha_produccion')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="lote">Lote</label>
                            <input type="text" name="lote" 
                                   class="form-control @error('lote') is-invalid @enderror" 
                                   value="{{ old('lote') }}">
                            @error('lote')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="observaciones">Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="2">{{ old('observaciones') }}</textarea>
                </div>

                <hr>

                <!-- MATERIAS PRIMAS (INSUMOS) -->
                <h4>Materias Primas / Insumos Utilizados</h4>
                <div class="table-responsive">
                    <table class="table table-bordered" id="tablaMateriasPrimas">
                        <thead class="bg-secondary">
                            <tr>
                                <th width="50%">Producto</th>
                                <th width="20%">Stock Disponible</th>
                                <th width="20%">Cantidad Usada</th>
                                <th width="10%">
                                    <button type="button" class="btn btn-success btn-sm" id="btnAgregarMateria">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="detallesMateriasPrimas">
                            <!-- Se llenará dinámicamente -->
                        </tbody>
                    </table>
                </div>

                <hr>

                <!-- PRODUCTOS TERMINADOS -->
                <h4>Productos Terminados / Resultado</h4>
                <div class="table-responsive">
                    <table class="table table-bordered" id="tablaProductosTerminados">
                        <thead class="bg-success">
                            <tr>
                                <th width="60%">Producto</th>
                                <th width="30%">Cantidad Producida</th>
                                <th width="10%">
                                    <button type="button" class="btn btn-success btn-sm" id="btnAgregarProducto">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="detallesProductosTerminados">
                            <!-- Se llenará dinámicamente -->
                        </tbody>
                    </table>
                </div>

                <hr>

                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i> Registrar Producción
                </button>
                <a href="{{ route('producciones.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-arrow-left"></i> Cancelar
                </a>
            </form>
        </div>
    </div>
@stop

@section('js')
<script>
    const productos = @json($productos);
    let contadorMaterias = 0;
    let contadorProductos = 0;

    // Agregar materia prima
    document.getElementById('btnAgregarMateria').addEventListener('click', function() {
        const tbody = document.getElementById('detallesMateriasPrimas');
        const fila = document.createElement('tr');
        fila.innerHTML = `
            <td>
                <select name="materias_primas[${contadorMaterias}][producto_id]" 
                        class="form-control select-producto-materia" 
                        data-index="${contadorMaterias}" required>
                    <option value="">Seleccione un producto</option>
                    ${productos.map(p => `<option value="${p.id}" data-stock="${p.stock}" data-unidad="${p.unidad_medida}">${p.nombre}</option>`).join('')}
                </select>
            </td>
            <td>
                <input type="text" class="form-control stock-disponible-${contadorMaterias}" readonly>
            </td>
            <td>
                <input type="number" name="materias_primas[${contadorMaterias}][cantidad]" 
                       class="form-control" step="0.01" min="0.01" required>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm btn-eliminar">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(fila);
        contadorMaterias++;
    });

    // Mostrar stock disponible al seleccionar producto
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('select-producto-materia')) {
            const index = e.target.dataset.index;
            const option = e.target.options[e.target.selectedIndex];
            const stock = option.dataset.stock || 0;
            const unidad = option.dataset.unidad || '';
            const inputStock = document.querySelector(`.stock-disponible-${index}`);
            if (inputStock) {
                inputStock.value = `${stock} ${unidad}`;
            }
        }
    });

    // Agregar producto terminado
    document.getElementById('btnAgregarProducto').addEventListener('click', function() {
        const tbody = document.getElementById('detallesProductosTerminados');
        const fila = document.createElement('tr');
        fila.innerHTML = `
            <td>
                <select name="productos_terminados[${contadorProductos}][producto_id]" 
                        class="form-control" required>
                    <option value="">Seleccione un producto</option>
                    ${productos.map(p => `<option value="${p.id}">${p.nombre} (${p.unidad_medida})</option>`).join('')}
                </select>
            </td>
            <td>
                <input type="number" name="productos_terminados[${contadorProductos}][cantidad]" 
                       class="form-control" step="0.01" min="0.01" required>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm btn-eliminar">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(fila);
        contadorProductos++;
    });

    // Eliminar fila
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-eliminar')) {
            e.target.closest('tr').remove();
        }
    });

    // Agregar al menos una fila de cada tipo al cargar
    document.getElementById('btnAgregarMateria').click();
    document.getElementById('btnAgregarProducto').click();

    // Validar antes de enviar
    document.getElementById('formProduccion').addEventListener('submit', function(e) {
        const materias = document.querySelectorAll('#detallesMateriasPrimas tr').length;
        const productos = document.querySelectorAll('#detallesProductosTerminados tr').length;

        if (materias === 0) {
            e.preventDefault();
            alert('Debe agregar al menos una materia prima');
            return false;
        }

        if (productos === 0) {
            e.preventDefault();
            alert('Debe agregar al menos un producto terminado');
            return false;
        }
    });
</script>
@stop