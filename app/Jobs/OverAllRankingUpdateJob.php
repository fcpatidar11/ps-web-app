<?php

namespace App\Jobs;

use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Log;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class OverAllRankingUpdateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $tries = 1;
    public $ev;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($ev)
    {
        $this->ev = $ev;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        ini_set('memory_limit', '4096M');
        Log::info("overall_ranking_update_start");
        $this->ev->overall_ranking_update();
        AthleteLogJob::dispatch($this->ev);
        Log::info("overall_ranking_update_stop");
    }
}
