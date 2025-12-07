<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TrainingTimesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'training_times' => [
                'required',
                'array',
                'max:5',
                function ($attribute, $value, $fail) {
                    $weekdays = array_column($value, 'weekday');
                    $uniqueWeekdays = array_unique($weekdays);
                    if (count($weekdays) !== count($uniqueWeekdays)) {
                        $fail('Duplicate weekdays are not allowed');
                    }
                }
            ],
            'training_times.*.hours' => ['required', 'integer', 'min:0', 'max:23'],
            'training_times.*.minutes' => ['required', 'integer', 'min:0', 'max:59'],
            'training_times.*.weekday' => ['required', 'integer', 'min:1', 'max:7'],
        ];
    }
}
