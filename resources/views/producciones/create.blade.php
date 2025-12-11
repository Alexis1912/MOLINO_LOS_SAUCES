@extends('adminlte::page')

@section('title', 'Nueva Producción')

@section('content_header')
    <h1>Nueva Producción</h1>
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

<form action="{{ route('producciones.store') }}" method="POST">
    @csrf

    <div class="card">
        <div class="card-body">

            <div class="form-group">
                <label>Código</label>
                <input type="text" name="codigo" value="{{ $codigo }}" readonly class="form-control">
            </div>

            <div class="form-group">
                <label>Fecha de Producción</label>
                <input type="date" name="fecha_produccion" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Lote</label>
                <input type="text" name="lote" class="form-control">
            </div>

            <h4>Materias Primas</h4>
            <table class="table" id="tablaMP">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>
                            <button type="button" class="btn btn-success" onclick="agregarMP()">Agregar</button>
                        </th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

            <h4>Productos Terminados</h4>
            <table class="table" id="tablaPT">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>
                            <button type="button" class="btn btn-success" onclick="agregarPT()">Agregar</button>
                        </th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

            <div class="form-group">
                <label>Observaciones</label>
                <textarea name="observaciones" class="form-control"></textarea>
            </div>

            <button class="btn btn-primary">Guardar</button>

        </div>
    </div>

</form>

<script>
    function agregarMP() {
        const tbody = document.querySelector('#tablaMP tbody');
        let fila = `
            <tr>
                <td>
                    <select name="materias_primas[][producto_id]" class="form-control">
                        @foreach($materiasPrimas as $p)
                            <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" name="materias_primas[][cantidad]" class="form-control" min="0.01" step="0.01">
                </td>
                <td>
                    <button type="button" class="btn btn-danger" onclick="this.closest('tr').remove()">X</button>
                </td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', fila);
    }

    function agregarPT() {
        const tbody = document.querySelector('#tablaPT tbody');
        let fila = `
            <tr>
                <td>
                    <select name="productos_terminados[][producto_id]" class="form-control">
                        @foreach($productosTerminados as $p)
                            <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" name="productos_terminados[][cantidad]" class="form-control" min="0.01" step="0.01">
                </td>
                <td>
                    <button type="button" class="btn btn-danger" onclick="this.closest('tr').remove()">X</button>
                </td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', fila);
    }
</script>

@stop
