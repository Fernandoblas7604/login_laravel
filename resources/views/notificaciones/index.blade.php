<div class="container" style="font-family: Arial, sans-serif; margin-top: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Centro de Notificaciones</h2>
        <a href="{{ route('productos.index') }}" class="btn btn-secondary">Volver a Productos</a>
    </div>

    @if($notificaciones->isEmpty())
        <div style="padding: 20px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 8px; text-align: center;">
            <p>No tienes notificaciones por el momento.</p>
        </div>
    @else
        <div class="list-group">
            @foreach($notificaciones as $n)
                <div style="padding: 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; {{ $n->read_at ? 'opacity: 0.7;' : 'background: #f0f7ff; border-left: 5px solid #007bff;' }}">
                    
                    <div>
                        <p style="margin: 0; {{ $n->read_at ? '' : 'font-weight: bold; color: #333;' }}">
                            {{ $n->data['mensaje'] ?? 'Aviso del sistema' }}
                        </p>
                        <small style="color: #888;">{{ $n->created_at->diffForHumans() }}</small>
                    </div>

                    @if(!$n->read_at)
                        <span style="background: #e74c3c; color: white; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: bold;">
                            NUEVA
                        </span>
                    @endif
                </div>
            @endforeach
        </div>

        <div style="margin-top: 20px;">
            {{ $notificaciones->links() }}
        </div>
    @endif
</div>