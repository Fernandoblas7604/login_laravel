<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $nombre = '';
    public string $email = '';
    public string $mensaje = '';
    public bool $enviado = false;

    protected array $rules = [
        'nombre'  => 'required|min:3',
        'email'   => 'required|email',
        'mensaje' => 'required|min:10',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function enviar()
    {
        $this->validate();

        $this->reset(['nombre', 'email', 'mensaje']);
        $this->enviado = true;
    }
}; ?>

<div class="card mt-5 shadow-sm">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Formulario de Contacto (UPTex)</h4>
    </div>
    <div class="card-body">
        @if($enviado)
            <div class="alert alert-success">
                ¡Mensaje enviado con éxito! Nos pondremos en contacto pronto.
            </div>
        @endif

        <form wire:submit.prevent="enviar">
            {{-- Campo Nombre --}}
            <div class="mb-3">
                <label class="form-label">Nombre:</label>
                <input type="text" wire:model.live="nombre" 
                       class="form-control @error('nombre') is-invalid @enderror" 
                       placeholder="Tu nombre completo">
                @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Correo Electrónico:</label>
                <input type="email" wire:model.live="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       placeholder="ejemplo@correo.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mensaje:</label>
                <textarea wire:model.live="mensaje" rows="4"
                          class="form-control @error('mensaje') is-invalid @enderror" 
                          placeholder="Escribe tu mensaje aquí..."></textarea>
                @error('mensaje') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <span wire:loading.remove>Enviar Comentarios</span>
                <span wire:loading>Enviando...</span>
            </button>
        </form>
    </div>
</div>