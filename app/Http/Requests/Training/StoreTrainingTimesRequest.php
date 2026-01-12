<?php

declare(strict_types=1);

namespace App\Http\Requests\Training;

use App\Data\Training\TrainingTimeConstants;
use Illuminate\Foundation\Http\FormRequest;

class StoreTrainingTimesRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            TrainingTimeConstants::KEY_TRAINING_TIMES => ['required', 'array', 'max:5'],
            TrainingTimeConstants::KEY_TRAINING_TIMES . '.*.hours' => ['required', 'integer', 'between:0,23'],
            TrainingTimeConstants::KEY_TRAINING_TIMES . '.*.minutes' => ['required', 'integer', 'between:0,59'],
            TrainingTimeConstants::KEY_TRAINING_TIMES . '.*.weekday' => [
                'required',
                'integer',
                'between:1,7',
                'distinct',
            ],
        ];
    }

    /**
     * @return string[]
     */
    public function messages(): array
    {
        return [
            'training_times.*.weekday.distinct' =>
                'Each weekday may only appear once in the training_times array.',
        ];
    }

}
