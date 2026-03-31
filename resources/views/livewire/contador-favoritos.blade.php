<?php

use Livewire\Volt\Component;
use App\Models\Producto;

new class extends Component {
    public int $total = 0;

    public function mount(): void {
        $this->total = auth()->user()->favoritos()->count();
    }

    public function toggleFavorito(int $productoId): void {
        $user = auth()->user();

        if ($user->favoritos()->where('producto_id', $productoId)->exists()) {
            $user->favoritos()->detach($productoId);
            $this->total--;
        } else {
            $user->favoritos()->attach($productoId);
            $this->total++;
        }
    }
}; ?>

<div class="inline-flex items-center px-3 py-1 bg-red-50 text-red-700 rounded-full border border-red-200 shadow-sm">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
    </svg>
    <span class="font-bold">Favoritos: {{ $total }}</span>
</div>