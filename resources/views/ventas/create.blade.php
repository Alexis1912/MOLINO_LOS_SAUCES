@extends('adminlte::page')

@section('title', 'Nueva Venta')

@section('content_header')
<h1><i class="fas fa-shopping-cart"></i> Nueva Venta</h1>
@stop

@section('content')

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    <button type="button" class="close" data-dismiss="alert">&times;</button>
    <i class="icon fas fa-ban"></i> {{ session('error') }}
</div>
@endif

<form action="{{ route('ventas.store') }}" method="POST" id="formVenta">
    @csrf

    <div class="row">

        <!-- Información del Cliente -->
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user"></i> Información del Cliente</h3>
                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Cliente</label>
                                <input type="text" name="cliente" class="form-control"
                                    value="Cliente General" placeholder="Nombre del cliente">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>NIT/CI</label>
                                <input type="text" name="nit" class="form-control" placeholder="NIT o Cédula">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tipo de Venta <span class="text-danger">*</span></label>
                                <select name="tipo_venta" class="form-control @error('tipo_venta') is-invalid @enderror"
                                    required id="tipoVenta">
                                    <option value="">Seleccione...</option>
                                    <option value="minorista" selected>Minorista</option>
                                    <option value="mayorista">Mayorista</option>
                                </select>
                                @error('tipo_venta')
                                  <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>
            </div>


            <!-- Productos -->
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-box"></i> Productos de la Venta</h3>
                </div>

                <div class="card-body">

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Seleccionar Producto:</label>
                                <select class="form-control" id="productoSelect">
                                    <option value="">-- Seleccione un producto --</option>
                                    @foreach($productos as $producto)
                                        <option value="{{ $producto->id }}"
                                            data-nombre="{{ $producto->nombre }}"
                                            data-precio-minorista="{{ $producto->precio_minorista }}"
                                            data-precio-mayorista="{{ $producto->precio_mayorista }}"
                                            data-stock="{{ $producto->stock }}">
                                            {{ $producto->nombre }} - Stock: {{ $producto->stock }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Cantidad:</label>
                                <input type="number" class="form-control" id="cantidadInput" min="1" value="1">
                            </div>
                        </div>

                        <div class="col-md-1">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-success btn-block" id="btnAgregar">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>


                    <!-- Tabla de productos -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="tablaProductos">
                            <thead class="bg-primary">
                                <tr>
                                    <th>Producto</th>
                                    <th width="100">Cantidad</th>
                                    <th width="120">Precio Unit.</th>
                                    <th width="120">Total</th>
                                    <th width="80">Acción</th>
                                </tr>
                            </thead>

                            <tbody id="productosBody">
                                <tr id="emptyRow">
                                    <td colspan="5" class="text-center text-muted">No hay productos agregados</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>


            <!-- Observaciones -->
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-comment"></i> Observaciones</h3>
                </div>

                <div class="card-body">
                    <textarea name="observaciones" class="form-control" rows="3"
                        placeholder="Observaciones adicionales..."></textarea>
                </div>
            </div>

        </div>


        <!-- Resumen -->
        <div class="col-md-4">
            <div class="card card-warning sticky-top" style="top: 20px;">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calculator"></i> Resumen de Venta</h3>
                </div>

                <div class="card-body">

                    <div class="form-group">
                        <label>Total parcial:</label>
                        <input type="text"
                            class="form-control form-control-lg text-right font-weight-bold"
                            id="subtotalDisplay" value="Bs. 0.00" readonly>
                        <input type="hidden" name="subtotal" id="subtotalInput" value="0">
                    </div>

                    <div class="form-group">
                        <label>Descuento:</label>
                        <input type="number" name="descuento" class="form-control text-right"
                            id="descuentoInput" min="0" step="0.01" value="0">
                    </div>

                    <hr>

                    <div class="form-group">
                        <label>TOTAL:</label>
                        <input type="text"
                            class="form-control form-control-lg text-right font-weight-bold bg-success"
                            id="totalDisplay" value="Bs. 0.00" readonly>
                        <input type="hidden" name="total" id="totalInput" value="0">
                    </div>

                    <button type="submit" class="btn btn-success btn-lg btn-block" id="btnGuardar">
                        <i class="fas fa-save"></i> Guardar Venta
                    </button>

                    <a href="{{ route('ventas.index') }}" class="btn btn-secondary btn-lg btn-block">
                        <i class="fas fa-times"></i> Cancelar
                    </a>

                </div>
            </div>
        </div>

    </div>
</form>

@stop


@section('css')
<style>
.table-hover tbody tr:hover { background-color: #f8f9fa; }
.sticky-top { position: sticky; z-index: 1020; }
#tablaProductos thead { position: sticky; top: 0; z-index: 10; }
</style>
@stop



@section('js')

<script>

let productosVenta = [];
let tipoVenta = 'minorista';

$('#tipoVenta').on('change', function () {
    tipoVenta = $(this).val();
    actualizarPrecios();
});


// Agregar producto
$('#btnAgregar').click(function () {

    const select = $('#productoSelect');
    const option = select.find(':selected');
    const cantidad = parseInt($('#cantidadInput').val());

    if (!option.val()) {
        Swal.fire('Error', 'Debe seleccionar un producto', 'error');
        return;
    }

    if (cantidad <= 0) {
        Swal.fire('Error', 'La cantidad debe ser mayor a 0', 'error');
        return;
    }

    const productoId = option.val();
    const productoNombre = option.data('nombre');
    const stock = option.data('stock');
    const precioMinorista = parseFloat(option.data('precio-minorista'));
    const precioMayorista = parseFloat(option.data('precio-mayorista'));

    if (cantidad > stock) {
        Swal.fire('Error', `Stock insuficiente. Disponible: ${stock}`, 'error');
        return;
    }

    const existe = productosVenta.findIndex(p => p.id == productoId);
    if (existe !== -1) {
        Swal.fire('Atención', 'El producto ya está agregado. Modifique la cantidad en la tabla.', 'warning');
        return;
    }

    const precio = tipoVenta === 'mayorista' ? precioMayorista : precioMinorista;

    productosVenta.push({
        id: productoId,
        nombre: productoNombre,
        cantidad: cantidad,
        precio_minorista: precioMinorista,
        precio_mayorista: precioMayorista,
        precio: precio,
        subtotal: precio * cantidad,
        stock: stock
    });

    actualizarTabla();
    calcularTotales();

    select.val('');
    $('#cantidadInput').val(1);
});


// Actualizar precios si cambia el tipo de venta
function actualizarPrecios() {
    productosVenta.forEach(producto => {
        producto.precio = tipoVenta === 'mayorista'
            ? producto.precio_mayorista
            : producto.precio_minorista;

        producto.subtotal = producto.precio * producto.cantidad;
    });
    actualizarTabla();
    calcularTotales();
}


// Actualizar tabla visual
function actualizarTabla() {
    const tbody = $('#productosBody');
    tbody.empty();

    if (productosVenta.length === 0) {
        tbody.append(`
            <tr id="emptyRow">
                <td colspan="5" class="text-center text-muted">No hay productos agregados</td>
            </tr>
        `);
        return;
    }

    productosVenta.forEach((producto, index) => {

        tbody.append(`
            <tr>
                <td>${producto.nombre}</td>

                <td>
                    <input type="number" class="form-control form-control-sm cantidad-input"
                        data-index="${index}" value="${producto.cantidad}"
                        min="1" max="${producto.stock}">
                </td>

                <td class="text-right">Bs. ${producto.precio.toFixed(2)}</td>
                <td class="text-right font-weight-bold">Bs. ${producto.subtotal.toFixed(2)}</td>

                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm btn-eliminar" data-index="${index}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `);

    });
}


// Cambiar cantidad
$(document).on('change', '.cantidad-input', function () {
    const index = $(this).data('index');
    const nuevaCantidad = parseInt($(this).val());
    const producto = productosVenta[index];

    if (nuevaCantidad > producto.stock) {
        Swal.fire('Error', `Stock insuficiente. Disponible: ${producto.stock}`, 'error');
        $(this).val(producto.cantidad);
        return;
    }

    producto.cantidad = nuevaCantidad;
    producto.subtotal = producto.precio * nuevaCantidad;

    actualizarTabla();
    calcularTotales();
});


// Eliminar producto
$(document).on('click', '.btn-eliminar', function () {
    const index = $(this).data('index');
    productosVenta.splice(index, 1);
    actualizarTabla();
    calcularTotales();
});


// Calcular totales
function calcularTotales() {
    const subtotal = productosVenta.reduce((sum, p) => sum + p.subtotal, 0);
    const descuento = parseFloat($('#descuentoInput').val()) || 0;
    const total = subtotal - descuento;

    $('#subtotalDisplay').val('Bs. ' + subtotal.toFixed(2));
    $('#subtotalInput').val(subtotal.toFixed(2));

    $('#totalDisplay').val('Bs. ' + total.toFixed(2));
    $('#totalInput').val(total.toFixed(2));
}


// Recalcular si cambia descuento
$('#descuentoInput').on('input', calcularTotales);


// Guardar formulario
$('#formVenta').submit(function (e) {

    if (productosVenta.length === 0) {
        e.preventDefault();
        Swal.fire('Error', 'Debe agregar al menos un producto', 'error');
        return false;
    }

    productosVenta.forEach((producto, index) => {
        $(this).append(`
            <input type="hidden" name="productos[${index}][id]" value="${producto.id}">
            <input type="hidden" name="productos[${index}][cantidad]" value="${producto.cantidad}">
        `);
    });

    $('#btnGuardar').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

});

</script>

@stop
