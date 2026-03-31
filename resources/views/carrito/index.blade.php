@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tu Carrito de Compras</h2>

    @php 
        $total = array_sum(array_map(fn($i) => $i['precio'] * $i['cantidad'], $carrito)); 
    @endphp

    <table class="table table-bordered mt-4">
        <thead class="table-dark">
            <tr>
                <th>Producto</th>
                <th>Precio Unitario</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($carrito as $id => $item)
                <tr>
                    <td>{{ $item['nombre'] }}</td>
                    <td>${{ number_format($item['precio'], 2) }}</td>
                    <td>
                        <form method="POST" action="{{ route('carrito.actualizar', $id) }}" class="d-inline">
                            @csrf 
                            @method('PATCH')
                            <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" style="width: 60px;">
                            <button class="btn btn-sm btn-info text-white">🔄</button>
                        </form>
                    </td>
                    <td>${{ number_format($item['precio'] * $item['cantidad'], 2) }}</td>
                    <td>
                        <form method="POST" action="{{ route('carrito.eliminar', $id) }}">
                            @csrf 
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Quitar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">El carrito está vacío.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <h3>Total a pagar: <strong>${{ number_format($total, 2) }}</strong></h3>
        
        <div>
           <form action="{{ route('carrito.vaciar') }}" method="POST">
    @csrf
    {{-- AGREGA ESTA LÍNEA AQUÍ --}}
    @method('DELETE') 
    
    <button type="submit" class="btn btn-danger">
        Vaciar Carrito
    </button>
</form>
</form>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary">Seguir Comprando</a>
            @if(count($carrito) > 0)
                <button class="btn btn-success">Finalizar Compra</button>
            @endif
        </div>
    </div>
</div>
@endsection