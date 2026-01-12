<?php

declare(strict_types=1);

namespace App\Data\Training;

use App\Models\Training;

class TrainingGenerationResult
{
    /**
     * @param int $createdToday
     * @param int $scheduledAsync
     * @param \App\Models\Training|null $trainingToday
     */
    public function __construct(
        public int $createdToday,
        public int $scheduledAsync,
        public ?Training $trainingToday,
    ) {
    }
}
