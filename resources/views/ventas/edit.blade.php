@extends('adminlte::page')

@section('title', 'Editar Venta')

@section('content_header')
    <h1>Editar Venta - {{ $venta->codigo_venta }}</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-info">
            <strong>Código de Venta:</strong> {{ $venta->codigo_venta }} | 
            <strong>Total:</strong> Bs. {{ number_format($venta->total, 2) }}
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>¡Errores en el formulario!</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ventas.update', $venta->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="cliente">Cliente</label>
                            <input type="text" class="form-control @error('cliente') is-invalid @enderror" 
                                   id="cliente" name="cliente" value="{{ old('cliente', $venta->cliente) }}">
                            @error('cliente')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="nit">NIT/CI</label>
                            <input type="text" class="form-control @error('nit') is-invalid @enderror" 
                                   id="nit" name="nit" value="{{ old('nit', $venta->nit) }}">
                            @error('nit')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tipo_venta">Tipo de Venta *</label>
                            <select class="form-control @error('tipo_venta') is-invalid @enderror" 
                                    id="tipo_venta" name="tipo_venta" required>
                                <option value="minorista" {{ old('tipo_venta', $venta->tipo_venta) == 'minorista' ? 'selected' : '' }}>Minorista</option>
                                <option value="mayorista" {{ old('tipo_venta', $venta->tipo_venta) == 'mayorista' ? 'selected' : '' }}>Mayorista</option>
                            </select>
                            @error('tipo_venta')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="observaciones">Observaciones</label>
                    <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                              id="observaciones" name="observaciones" rows="3">{{ old('observaciones', $venta->observaciones) }}</textarea>
                    @error('observaciones')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <hr>

                <h5>Productos Vendidos (No editable)</h5>
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Unit.</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($venta->detalles as $detalle)
                        <tr>
                            <td>{{ $detalle->producto->nombre ?? 'Producto eliminado' }}</td>
                            <td>{{ $detalle->cantidad }}</td>
                            <td>Bs. {{ number_format($detalle->precio_unitario, 2) }}</td>
                            <td>Bs. {{ number_format($detalle->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">TOTAL:</th>
                            <th>Bs. {{ number_format($venta->total, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Los productos ya vendidos no se pueden modificar. Solo puedes editar los datos del cliente y observaciones.
                </div>

                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar Venta
                    </button>
                    <a href="{{ route('ventas.show', $venta->id) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection