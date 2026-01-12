<?php

namespace App\Services\Training;

use App\Data\Training\TrainingGenerationResult;

interface TrainingGeneratorInterface
{
    /**
     * @param array $trainingTimes
     *
     * @return \App\Data\Training\TrainingGenerationResult
     */
    public function generate(array $trainingTimes): TrainingGenerationResult;
}
