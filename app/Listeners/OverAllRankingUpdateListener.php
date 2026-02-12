<?php

namespace App\Listeners;

use App\Events\OverAllRankingUpdate;
use App\Http\Controllers\EventController;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log as FileLog;

class OverAllRankingUpdateListener implements ShouldQueue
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
    public function handle(OverAllRankingUpdate $event)
    {
        try {
            FileLog::info('OverAll_Ranking_Update_Listener_Start');
            $this->ev_controller->overall_ranking_update();
            FileLog::info('OverAll_Ranking_Update_Listener_Stop');
        } catch (Exception $e) {
            FileLog::info('CATCH => OverAllRankingUpdateListener ERROR', [$e->getMessage()]);
        }
    }
}
