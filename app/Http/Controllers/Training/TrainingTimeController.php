<?php

declare(strict_types=1);

namespace App\Http\Controllers\Training;

use App\Data\Training\TrainingTimeConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\Training\StoreTrainingTimesRequest;
use App\Services\Training\TrainingGeneratorInterface;
use Illuminate\Http\JsonResponse;

class TrainingTimeController extends Controller
{
    /**
     * @param \App\Http\Requests\Training\StoreTrainingTimesRequest $request
     * @param \App\Services\Training\TrainingGeneratorInterface $generator
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(
        StoreTrainingTimesRequest $request,
        TrainingGeneratorInterface $generator,
    ): JsonResponse {
        $trainingTimes = $request->validated(TrainingTimeConstants::KEY_TRAINING_TIMES);
        $result = $generator->generate($trainingTimes);

        return response()->json([
            'created_today' => $result->createdToday,
            'scheduled_async' => $result->scheduledAsync,
            'training' => $result->trainingToday
                ? [
                    'id' => $result->trainingToday->id,
                    'scheduled_at' => $result->trainingToday->scheduled_at->toIso8601String(),
                ]
                : null,
        ]);
    }
}
