<?php

namespace App\Listeners;

class DbMigrated
{
    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        if (\App::isLocal()) {
            \Artisan::call('ide');
            \Cache::flush();
        }
    }
}
