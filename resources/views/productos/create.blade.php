{{-- 1. IMPORTANTE: Se agregó enctype="multipart/form-data" para permitir envío de archivos --}}
<form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}">
        @error('nombre')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Categoría:</label>
        <select name="categoria_id" class="form-control">
            <option value="">Seleccione una categoría</option>
            @foreach($categorias as $cat)
                <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->nombre }}
                </option>
            @endforeach
        </select>
        @error('categoria_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Precio:</label>
        <input type="number" name="precio" step="0.01" class="form-control" value="{{ old('precio') }}">
        @error('precio')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Stock:</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock') }}">
        @error('stock')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Descripción:</label>
        <textarea name="descripcion" class="form-control">{{ old('descripcion') }}</textarea>
    </div>

    {{-- 2. NUEVO: Campo para seleccionar la imagen --}}
    <div class="mb-3">
        <label>Imagen del Producto:</label>
        <input type="file" name="imagen" class="form-control" accept="image/*">
        @error('imagen')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">Guardar Producto</button>
</form>