<?php

declare(strict_types=1);

namespace App\Jobs\Training;

use App\Data\Training\TrainingTimeConstants;
use App\Models\Training;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

class CreateTraining implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @param string $scheduledAt
     */
    public function __construct(
        public readonly string $scheduledAt
    ) {
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        Training::firstOrCreate([
            TrainingTimeConstants::SCHEDULED_AT => Carbon::parse($this->scheduledAt),
        ]);
    }
}
