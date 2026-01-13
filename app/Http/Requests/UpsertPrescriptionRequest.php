<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class UpsertPrescriptionRequest extends FormRequest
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
            'note' => ['nullable', 'string'],

            'lines' => ['required', 'array', 'min:1'],
            'lines.*.medicine_id' => ['required', 'uuid'],
            'lines.*.medicine_name' => ['nullable', 'string', 'max:255'],
            'lines.*.qty' => ['required', 'integer', 'min:1'],
            'lines.*.dose' => ['required', 'string', 'max:255'],
            'lines.*.frequency' => ['nullable', 'string', 'max:255'],
            'lines.*.duration_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'lines.*.note' => ['nullable', 'string'],
        ];
    }

    protected function passedValidation(): void
    {
        $ids = collect($this->input('lines', []))->pluck('medicine_id')->filter();
        if ($ids->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages([
                'lines' => ['Duplikasi medicine_id dalam 1 resep tidak diizinkan.'],
            ]);
        }
    }
}
