<?php

namespace App\Jobs;

use App\Http\Controllers\EventController;
use App\Http\Controllers\TeamController;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;

class AthleteLogJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $tries = 1;
    public $ev;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(EventController $ev)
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
        Log::info("athlelte_update_from_log_start");
        $this->ev->athlelte_update_from_log();
        AthleteUpdateJob::dispatch(new TeamController());
        Log::info("athlelte_update_from_log_stop");
    }
}
