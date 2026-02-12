<?php

namespace App\Listeners;

use App\Events\AllCron;
use App\Http\Controllers\EventController;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log as FileLog;

class CronRunning implements ShouldQueue
{
    use InteractsWithQueue;
    
    public $tries = 5;
    
    /**
     * Create the event listener.
     *
     * @return void
     */
    public $ev_controller;

    public function __construct(EventController $ev_controller)
    {
        $this->ev_controller=$ev_controller;
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\AllCron  $event
     * @return void
     */
    public function handle(AllCron $event)
    {
        try {
            FileLog::info('CronRunning');
            $this->ev_controller->allCron();
        } catch (Exception $e) {
            FileLog::info('CATCH => CronRunning ERROR', [$e->getMessage()]);
        }
    }
}
