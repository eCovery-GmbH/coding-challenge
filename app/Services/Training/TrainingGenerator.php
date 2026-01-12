<?php

declare(strict_types=1);

namespace App\Services\Training;

use App\Data\Training\TrainingGenerationResult;
use App\Data\Training\TrainingTimeConstants;
use App\Jobs\Training\CreateTraining;
use App\Models\Training;
use Illuminate\Support\Carbon;

class TrainingGenerator implements TrainingGeneratorInterface
{
    /**
     * @param array $trainingTimes
     *
     * @return \App\Data\Training\TrainingGenerationResult
     */
    public function generate(array $trainingTimes): TrainingGenerationResult
    {
        $today = Carbon::today();
        $endDate = $today->copy()->addWeeks(4);

        $createdTodayCount = 0;
        $scheduledAsyncCount = 0;
        $trainingToday = null;

        foreach ($trainingTimes as $trainingTime) {
            [$createdToday, $scheduledAsync, $todayTraining] = $this->scheduleForSingleTime(
                $today,
                $endDate,
                (int) $trainingTime['weekday'],
                (int) $trainingTime['hours'],
                (int) $trainingTime['minutes'],
            );

            $createdTodayCount += $createdToday;
            $scheduledAsyncCount += $scheduledAsync;

            if ($todayTraining !== null) {
                $trainingToday = $todayTraining;
            }
        }

        return new TrainingGenerationResult(
            createdToday: $createdTodayCount,
            scheduledAsync: $scheduledAsyncCount,
            trainingToday: $trainingToday,
        );
    }

    /**
     * @param \Illuminate\Support\Carbon $today
     * @param \Illuminate\Support\Carbon $endDate
     * @param int $weekday
     * @param int $hours
     * @param int $minutes
     *
     * @return array{int,int,?Training} [createdTodayCount, scheduledAsyncCount, trainingToday]
     */
    private function scheduleForSingleTime(
        Carbon $today,
        Carbon $endDate,
        int $weekday,
        int $hours,
        int $minutes,
    ): array {
        $createdTodayCount = 0;
        $scheduledAsyncCount = 0;
        $trainingToday = null;

        $currentDate = $this->firstDateForWeekday($today, $weekday);

        while ($currentDate->lessThanOrEqualTo($endDate)) {
            $scheduledAt = $currentDate->copy()->setTime($hours, $minutes);

            if ($scheduledAt->isSameDay($today)) {
                $training = Training::firstOrCreate([
                    TrainingTimeConstants::SCHEDULED_AT => $scheduledAt,
                ]);

                if ($training->wasRecentlyCreated) {
                    $createdTodayCount++;
                }

                $trainingToday = $training;
            } else {
                CreateTraining::dispatch($scheduledAt->toIso8601String());
                $scheduledAsyncCount++;
            }

            $currentDate->addWeek();
        }

        return [$createdTodayCount, $scheduledAsyncCount, $trainingToday];
    }

    /**
     * @param \Illuminate\Support\Carbon $today
     * @param int $weekday
     *
     * @return \Illuminate\Support\Carbon
     */
    private function firstDateForWeekday(Carbon $today, int $weekday): Carbon
    {
        $todayDow = $today->isoWeekday();
        $daysUntil = ($weekday - $todayDow + 7) % 7;

        return $today->copy()->addDays($daysUntil);
    }
}
