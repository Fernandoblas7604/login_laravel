<?php

namespace App\Notifications;

use App\Models\Producto;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StockBajoDB extends Notification
{
    use Queueable;

    public function __construct(public Producto $producto) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'mensaje'     => ' STOCK BAJO: El producto ' . $this->producto->nombre . ' tiene solo ' . $this->producto->stock . ' unidades.',
            'producto_id' => $this->producto->id,
            'stock_actual'=> $this->producto->stock,
            'url'         => route('productos.index'),
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
