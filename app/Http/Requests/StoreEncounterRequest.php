<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEncounterRequest extends FormRequest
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
            'patient_id' => ['required', 'uuid', 'exists:patients,id'],
            'encountered_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],

            'height' => ['nullable', 'numeric', 'min:30', 'max:250'],
            'weight' => ['nullable', 'numeric', 'min:1', 'max:400'],
            'systole' => ['nullable', 'integer', 'min:50', 'max:250'],
            'diastole' => ['nullable', 'integer', 'min:30', 'max:150'],
            'heart_rate' => ['nullable', 'integer', 'min:20', 'max:250'],
            'respiration_rate' => ['nullable', 'integer', 'min:5', 'max:80'],
            'temperature' => ['nullable', 'numeric', 'min:30', 'max:45'],
            'spo2' => ['nullable', 'integer', 'min:50', 'max:100'],
        ];
    }
}
