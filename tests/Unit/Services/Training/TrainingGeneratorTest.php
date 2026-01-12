<?php

namespace Tests\Unit\Services\Training;

use App\Data\Training\TrainingGenerationResult;
use App\Jobs\Training\CreateTraining;
use App\Models\Training;
use App\Services\Training\TrainingGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class TrainingGeneratorTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_creates_training_for_today_and_dispatches_future_jobs(): void
    {
        Carbon::setTestNow(Carbon::parse('2025-02-17 10:00:00'));
        Bus::fake();

        $generator = new TrainingGenerator();

        $trainingTimes = [
            [
                'hours' => 16,
                'minutes' => 0,
                'weekday' => 1, // Montag
            ],
        ];

        /** @var TrainingGenerationResult $result */
        $result = $generator->generate($trainingTimes);
        $this->assertEquals(1, $result->createdToday);
        $this->assertEquals(1, Training::count());

        $training = Training::first();
        $this->assertNotNull($training);
        $this->assertTrue($training->scheduled_at->isSameDay(Carbon::today()));
        $this->assertEquals(16, $training->scheduled_at->hour);
        $this->assertEquals(0, $training->scheduled_at->minute);
        $this->assertNotNull($result->trainingToday);
        $this->assertTrue(
            $result->trainingToday->is($training),
            'trainingToday should reference the created Training model'
        );

        $this->assertEquals(4, $result->scheduledAsync);

        Bus::assertDispatched(CreateTraining::class, 4);
        Bus::assertDispatched(CreateTraining::class, function (CreateTraining $job) {
            $date = Carbon::parse($job->scheduledAt);

            return $date->isoWeekday() === 1
                && $date->greaterThan(Carbon::today())
                && $date->lessThanOrEqualTo(Carbon::today()->copy()->addWeeks(4));
        });
    }

    /** @test */
    public function it_does_not_create_duplicate_training_for_today(): void
    {
        Carbon::setTestNow(Carbon::parse('2025-02-17 10:00:00'));
        Bus::fake();

        $generator = new TrainingGenerator();

        $trainingTimes = [
            [
                'hours' => 16,
                'minutes' => 0,
                'weekday' => 1, // Montag
            ],
        ];

        $firstResult = $generator->generate($trainingTimes);

        $this->assertEquals(1, $firstResult->createdToday);
        $this->assertEquals(1, Training::count());

        $secondResult = $generator->generate($trainingTimes);

        $this->assertEquals(
            1,
            Training::count(),
            'There should still be only one training for today in the database'
        );

        $this->assertEquals(0, $secondResult->createdToday);
        $this->assertNotNull($secondResult->trainingToday);
        $this->assertTrue(
            $secondResult->trainingToday->is(Training::first()),
            'trainingToday should reference the existing Training model'
        );
    }
}
