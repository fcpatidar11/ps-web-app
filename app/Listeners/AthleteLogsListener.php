<?php

namespace App\Listeners;

use App\Events\AthleteLogs;
use App\Http\Controllers\EventController;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log as FileLog;

class AthleteLogsListener implements ShouldQueue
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
    public function handle(AthleteLogs $event)
    {
        try {
            FileLog::info('Athlete_Logs_Listener_Start');
            $this->ev_controller->athlelte_update_from_log();
            FileLog::info('Athlete_Logs_Listener_Stop');
        } catch (Exception $e) {
            FileLog::info('CATCH => AthleteLogsListener ERROR', [$e->getMessage()]);
        }
    }
}
