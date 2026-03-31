<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <div class="card">
        <div class="card-header"><h4>Editar: {{ $producto->nombre }}</h4></div>
        <div class="card-body">
            {{-- 1. Se agrega enctype para permitir el envío de la imagen --}}
            <form method="POST" action="{{ route('productos.update', $producto->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" value="{{ $producto->nombre }}" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control">{{ $producto->descripcion }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio</label>
                        <input type="number" name="precio" step="0.01" value="{{ $producto->precio }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" value="{{ $producto->stock }}" class="form-control" required>
                    </div>
                </div>

                {{-- 2. Nuevo campo para la Imagen --}}
                <div class="mb-3">
                    <label class="form-label">Imagen del Producto</label>
                    <input type="file" name="imagen" class="form-control" accept="image/*">
                    
                    {{-- 3. Vista previa de la imagen actual si existe --}}
                    @if($producto->imagen)
                        <div class="mt-3">
                            <p class="text-muted small">Imagen actual:</p>
                            <img src="{{ asset('storage/' . $producto->imagen) }}" alt="Imagen actual" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                    @endif
                    
                    @error('imagen')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
                    <a href="{{ route('productos.index') }}" class="btn btn-secondary">Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>