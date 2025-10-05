<?php

return [
    /* Package Service Providers... */
    //

    /* Application Service Providers... */
    App\Providers\AppServiceProvider::class,
    App\Providers\RouteServiceProvider::class,
    App\Providers\MacroServiceProvider::class,
    App\Providers\AliasServiceProvider::class,
    App\Providers\AuthServiceProvider::class,
    App\Providers\EventServiceProvider::class,
    App\Providers\ViewServiceProvider::class,
    //App\Providers\BroadcastServiceProvider::class, // <-- Uncomment this for Pusher/Websockets
    //App\Providers\ApiServiceProvider::class,
];
