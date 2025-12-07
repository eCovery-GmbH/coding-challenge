<?php

namespace App\Jobs;

use App\Models\Training;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

class CreateTrainingJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $scheduledAt
    )
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (!Training::where('scheduled_at', $this->scheduledAt)->exists()) {
            Training::create([
                'scheduled_at' => $this->scheduledAt
            ]);
        }
    }
}
