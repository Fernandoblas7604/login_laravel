<?php

namespace App\Providers;

use App\Events\ProductoGuardado; 
use App\Listeners\RegistrarActividad; 
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * El mapa de los listeners de eventos para la aplicación.
     *
     * @var array<class-string
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        ProductoGuardado::class => [
            RegistrarActividad::class,
            
        ],
    ];

   
    public function boot(): void
    {
        
    }
}
