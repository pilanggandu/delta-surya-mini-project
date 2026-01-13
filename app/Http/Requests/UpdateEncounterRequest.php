<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEncounterRequest extends FormRequest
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
            'encountered_at' => ['sometimes', 'date'],
            'notes' => ['sometimes', 'nullable', 'string'],

            'height' => ['sometimes', 'nullable', 'numeric', 'min:30', 'max:250'],
            'weight' => ['sometimes', 'nullable', 'numeric', 'min:1', 'max:400'],
            'systole' => ['sometimes', 'nullable', 'integer', 'min:50', 'max:250'],
            'diastole' => ['sometimes', 'nullable', 'integer', 'min:30', 'max:150'],
            'heart_rate' => ['sometimes', 'nullable', 'integer', 'min:20', 'max:250'],
            'respiration_rate' => ['sometimes', 'nullable', 'integer', 'min:5', 'max:80'],
            'temperature' => ['sometimes', 'nullable', 'numeric', 'min:30', 'max:45'],
            'spo2' => ['sometimes', 'nullable', 'integer', 'min:50', 'max:100'],
        ];
    }
}
