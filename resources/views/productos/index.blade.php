@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <livewire:buscador-productos />
        </div>
        
        <div class="d-flex align-items-center gap-3">
            
            <livewire:contador-favoritos />

            <a href="{{ route('carrito.index') }}" 
               style="text-decoration: none; color: white; background: #3498db; padding: 10px 20px; border-radius: 25px; font-family: Arial, sans-serif; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                🛒 Mi Carrito 
                @if(session('carrito') && count(session('carrito')) > 0)
                    <span style="background: #e74c3c; border-radius: 50%; padding: 2px 7px; font-size: 12px;">{{ count(session('carrito')) }}</span>
                @endif
            </a>

            @auth
                @php $unread = auth()->user()->unreadNotifications->count(); @endphp
                <a href="{{ route('notificaciones.index') }}" 
                   style="text-decoration: none; color: #333; background: #eee; padding: 10px 20px; border-radius: 25px; position: relative;">
                    Notificaciones
                    @if($unread > 0)
                        <span style="background: red; color: white; border-radius: 50%; padding: 2px 8px; font-size: 12px; font-weight: bold; position: absolute; top: -5px; right: -5px; border: 2px solid white;">
                            {{ $unread }}
                        </span>
                    @endif
                </a>
            @endauth
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <h2 class="mt-4">Lista de Productos</h2>

    @if(auth()->user()->rol === 'admin')
        <a href="{{ route('productos.create') }}" class="btn btn-primary mb-3">Nuevo Producto</a>
    @endif

    <div class="mb-4">
        <form method="GET" action="{{ route('productos.index') }}" class="d-flex align-items-center">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Filtrar tabla..." class="form-control me-2" style="width: 300px;">
            <button type="submit" class="btn btn-primary me-2">Buscar</button>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary">Limpiar</a>
        </form>
    </div>

    <table class="table table-hover border">
        <thead class="table-dark">
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Categoría</th>
                <th class="text-center">Compra y Favoritos</th>
                @if(auth()->user()->rol === 'admin')
                    <th>Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $p)
                <tr>
                    <td>
                        @if($p->imagen)
                            <img src="{{ asset('storage/' . $p->imagen) }}" alt="{{ $p->nombre }}" width="60" class="img-thumbnail">
                        @else
                            <span class="text-muted text-xs">Sin foto</span>
                        @endif
                    </td>
                    <td>{{ $p->nombre }}</td>
                    <td><strong>${{ number_format($p->precio, 2) }}</strong></td>
                    <td>{{ $p->stock }}</td>
                    <td>{{ $p->categoria->nombre ?? 'Sin categoría' }}</td>
                    
                    <td class="text-center">
                        <div class="d-flex justify-content-center align-items-center gap-2">
                            <form action="{{ route('carrito.agregar', $p->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">➕ Carrito</button>
                            </form>

                            <button 
                                wire:click="$dispatchTo('contador-favoritos', 'toggleFavorito', { productoId: {{ $p->id }} })"
                                class="btn btn-outline-danger btn-sm"
                                title="Añadir a favoritos">
                                ❤️
                            </button>
                        </div>
                    </td>

                    @if(auth()->user()->rol === 'admin')
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('productos.edit', $p->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('productos.destroy', $p->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $productos->appends(['search' => $search])->links() }}
    </div>

    <div class="mt-5 d-flex gap-2 border-top pt-3">
        <a href="{{ route('reportes.pdf') }}" class="btn btn-outline-danger btn-sm">PDF</a>
        <a href="{{ route('reportes.excel') }}" class="btn btn-outline-success btn-sm">Excel</a>
    </div>

    <div class="row mt-5 mb-5 justify-content-center">
        <div class="col-md-8">
            <livewire:formulario-contacto />
        </div>
    </div>
</div> 
@endsection