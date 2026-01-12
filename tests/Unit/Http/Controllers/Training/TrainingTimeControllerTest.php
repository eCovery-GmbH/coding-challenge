<?php

namespace Tests\Unit\Http\Controllers\Training;

use App\Data\Training\TrainingGenerationResult;
use App\Data\Training\TrainingTimeConstants;
use App\Http\Controllers\Training\TrainingTimeController;
use App\Http\Requests\Training\StoreTrainingTimesRequest;
use App\Models\Training;
use App\Services\Training\TrainingGeneratorInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Mockery;
use Tests\TestCase;

class TrainingTimeControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** @test */
    public function it_returns_expected_json_when_training_for_today_exists(): void
    {
        // Arrange
        $trainingTimes = [
            [
                'hours' => 16,
                'minutes' => 30,
                'weekday' => 1,
            ],
        ];

        // Mock des Form Requests
        $request = Mockery::mock(StoreTrainingTimesRequest::class);
        $request->shouldReceive('validated')
            ->once()
            ->with(TrainingTimeConstants::KEY_TRAINING_TIMES)
            ->andReturn($trainingTimes);

        // Fake-Training-Model für das Ergebnis
        $training = new Training();
        $training->id = 42;
        $training->scheduled_at = Carbon::parse('2025-02-17 16:30:00');

        // Result-DTO, wie es der Generator zurückgibt
        $result = new TrainingGenerationResult(
            createdToday: 1,
            scheduledAsync: 3,
            trainingToday: $training,
        );

        // Mock des Services
        $generator = Mockery::mock(TrainingGeneratorInterface::class);
        $generator->shouldReceive('generate')
            ->once()
            ->with($trainingTimes)
            ->andReturn($result);

        $controller = new TrainingTimeController();

        // Act
        /** @var JsonResponse $response */
        $response = $controller->store($request, $generator);

        // Assert
        $this->assertInstanceOf(JsonResponse::class, $response);

        $data = $response->getData(true);

        $this->assertSame(1, $data['created_today']);
        $this->assertSame(3, $data['scheduled_async']);
        $this->assertIsArray($data['training']);
        $this->assertSame(42, $data['training']['id']);
        $this->assertSame(
            $training->scheduled_at->toIso8601String(),
            $data['training']['scheduled_at'],
        );
    }

    /** @test */
    public function it_returns_null_training_when_no_training_for_today_exists(): void
    {
        // Arrange
        $trainingTimes = [
            [
                'hours' => 16,
                'minutes' => 30,
                'weekday' => 1,
            ],
        ];

        $request = Mockery::mock(StoreTrainingTimesRequest::class);
        $request->shouldReceive('validated')
            ->once()
            ->with(TrainingTimeConstants::KEY_TRAINING_TIMES)
            ->andReturn($trainingTimes);

        $result = new TrainingGenerationResult(
            createdToday: 0,
            scheduledAsync: 4,
            trainingToday: null,
        );

        $generator = Mockery::mock(TrainingGeneratorInterface::class);
        $generator->shouldReceive('generate')
            ->once()
            ->with($trainingTimes)
            ->andReturn($result);

        $controller = new TrainingTimeController();

        // Act
        /** @var JsonResponse $response */
        $response = $controller->store($request, $generator);

        // Assert
        $data = $response->getData(true);

        $this->assertSame(0, $data['created_today']);
        $this->assertSame(4, $data['scheduled_async']);
        $this->assertNull($data['training']);
    }
}
