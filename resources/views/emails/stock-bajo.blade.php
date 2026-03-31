@component('mail::message')
# ⚠️ Alerta de Stock Bajo

El siguiente producto ha alcanzado un nivel de stock crítico en el inventario:

@component('mail::table')
| Campo    | Valor |
| :------- | :---- |
| **Producto** | {{ $producto->nombre }} |
| **Stock** | {{ $producto->stock }} unidades |
| **Precio** | ${{ number_format($producto->precio, 2) }} |
@endcomponent

@component('mail::button', ['url' => url('/productos')])
Ver Inventario Completo
@endcomponent

Gracias,<br>
El equipo de {{ config('app.name') }}
@endcomponent
