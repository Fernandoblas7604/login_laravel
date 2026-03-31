<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        h1 { color: #1A3A5C; text-align: center; text-transform: uppercase; margin-bottom: 0; }
        .fecha { text-align: center; color: #666; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #0D7C8C; color: #ffffff; padding: 10px; text-align: left; text-transform: uppercase; }
        td { padding: 8px; border-bottom: 1px solid #eeeeee; }
        
        tr:nth-child(even) { background: #F9F9F9; }
        
        .precio { text-align: right; font-weight: bold; }
        .stock { text-align: center; }
    </style>
</head>
<body>

    <h1>Catálogo de Productos - UPTex</h1>
    <p class="fecha">Reporte generado el: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->nombre }}</td>
                <td>{{ $p->categoria->nombre ?? 'Sin categoría' }}</td>
                <td class="precio">${{ number_format($p->precio, 2) }}</td>
                <td class="stock">{{ $p->stock }} unidades</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>