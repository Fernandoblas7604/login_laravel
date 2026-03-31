<?php

use App\Models\Producto;
use Livewire\Volt\Component;

new class extends Component {
    public $busqueda = '';

    public function with()
    {
        return [
            'productos' => Producto::when($this->busqueda, function($q) {
                $q->where('nombre', 'LIKE', '%' . $this->busqueda . '%');
            })->limit(10)->get(),
        ];
    }
}; ?>

<div class="p-4 bg-white shadow-sm rounded-lg border mb-6">
    <label class="block text-sm font-medium text-gray-700 mb-2">Buscador en Tiempo Real (Livewire Volt)</label>
    
    <input 
        wire:model.live="busqueda" 
        type="text" 
        placeholder="Escribe el nombre de un producto..." 
        class="form-control w-full p-2 border border-blue-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
    />

    <div class="mt-4 space-y-2">
        @foreach($productos as $p)
            <div class="flex justify-between p-2 hover:bg-blue-50 rounded border-b border-gray-100 last:border-0">
                <span class="font-semibold text-gray-800">{{ $p->nombre }}</span>
                <span class="text-blue-600 font-bold">${{ number_format($p->precio, 2) }}</span>
            </div>
        @endforeach

        
        @if($productos->isEmpty() && $busqueda)
            <p class="text-red-500 text-sm italic mt-2">
                No se encontraron coincidencias para "{{ $busqueda }}"
            </p>
        @endif
    </div>
</div>