<?php

namespace App\Jobs;

use App\Http\Controllers\EventController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Log;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class AthleteUpdateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $tries = 1;
    public $ev;
    public $tc;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($tc)
    {
        $this->tc = $tc;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        ini_set('memory_limit', '4096M');
        Log::info("athlete_log_start:");
        $this->tc->athlete_log();
        Log::info("athlete_log_stop".PHP_EOL);
    }
}
