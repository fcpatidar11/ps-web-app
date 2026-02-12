<?php

namespace App\Listeners;

use App\Events\Over;
use App\Http\Controllers\EventController;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log as FileLog;

class OverListener implements ShouldQueue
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
        $this->ev_controller = $ev_controller;
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\AllCron  $event
     * @return void
     */
    public function handle(Over $event)
    {
        try {
            FileLog::info('OverListener_Start');
            $this->ev_controller->over();
            FileLog::info('OverListener_Stop');
        } catch (Exception $e) {
            FileLog::info('CATCH => OverListener ERROR', [$e->getMessage()]);
        }
    }
}
