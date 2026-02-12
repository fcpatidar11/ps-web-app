<?php

namespace App\Jobs;

use App\Http\Controllers\EventController;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;

class AgeWiseJob implements ShouldQueue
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
        Log::debug("Age_wise_start");
        $this->ev->age_wise();
        OverAllRankingUpdateJob::dispatch($this->ev);
        Log::info("Age_wise_stop");
    }
}
