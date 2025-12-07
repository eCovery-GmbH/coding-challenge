<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrainingTimesRequest;
use App\Jobs\CreateTrainingJob;
use App\Models\Training;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class TrainingTimeController extends Controller
{
    public function store(TrainingTimesRequest $request): JsonResponse
    {
        $validatedTrainingTimesData = $request->training_times;
        $today = Carbon::today();
        $scheduledAsyncCount = 0;
        $scheduledSyncCount = 0;
        $createdTraining = 0;

        foreach ($validatedTrainingTimesData as $trainingTime) {
            $weekday = $trainingTime['weekday'];
            $hours = $trainingTime['hours'];
            $minutes = $trainingTime['minutes'];
            $currentScheduledDate = $today->copy();
            if ($currentScheduledDate->isoWeekday() !== $weekday) {
                $currentScheduledDate = $currentScheduledDate->next($weekday);
            }
            for ($i = 0; $i < 4; $i++) {
                $scheduled = $currentScheduledDate->copy()->setTime($hours, $minutes);

                if ($scheduled->isToday()) {
                    $training = Training::firstOrCreate([
                        'scheduled_at' => $scheduled
                    ]);
                    $scheduledSyncCount = 1;
                    $createdTraining = $training;
                }
                else {
                    CreateTrainingJob::dispatch(
                        $scheduled
                    );
                    $scheduledAsyncCount++;
                }
                $currentScheduledDate->addWeek();
            }
        }
        return response()->json([
            'created_today' => $scheduledSyncCount,
            'scheduled_async' => $scheduledAsyncCount,
            'training' => $createdTraining ? [
                'id' => $createdTraining->id,
                'scheduled_at' => $createdTraining->scheduled_at->toIso8601String()
            ] : null
        ]);
    }
}
