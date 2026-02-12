<?php

namespace App\Listeners;

use App\Events\AgeWise;
use App\Http\Controllers\EventController;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log as FileLog;

class AgeWiseListener implements ShouldQueue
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
    public function handle(AgeWise $event)
    {
        try {
            FileLog::info('Age_Wise_Listener_Start');
            $this->ev_controller->age_wise();
            FileLog::info('Age_Wise_Listener_Finished');
        } catch (Exception $e) {
            FileLog::info('CATCH => AgeWiseListener ERROR', [$e->getMessage()]);
        }
    }
}
