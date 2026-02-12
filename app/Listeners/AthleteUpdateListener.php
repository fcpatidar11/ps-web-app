<?php

namespace App\Listeners;

use App\Events\AthleteUpdate;
use App\Http\Controllers\TeamController;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log as FileLog;

class AthleteUpdateListener implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 5;
    /**
     * Create the event listener.
     *
     * @return void
     */
    public $team_controller;

    public function __construct(TeamController $team_controller)
    {
        $this->team_controller = $team_controller;
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\AllCron  $event
     * @return void
     */
    public function handle(AthleteUpdate $event)
    {
        try {
            FileLog::info('Athlete_Update_Listener_Start');
            $this->team_controller->athlete_log();
            FileLog::info('Athlete_Update_Listener_Stop');
        } catch (Exception $e) {
            FileLog::info('CATCH => AthleteUpdateListener ERROR', [$e->getMessage()]);
        }
    }
}
