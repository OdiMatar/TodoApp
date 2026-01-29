<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubtaakRequest extends FormRequest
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
            'TaakId' => 'required|exists:taken,Id',
            'Titel' => 'required|string|max:200',
            'sortering' => 'sometimes|integer|min:0',
            'Opmerking' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'TaakId.required' => 'De taak is verplicht.',
            'TaakId.exists' => 'De geselecteerde taak bestaat niet.',
            'Titel.required' => 'De titel is verplicht.',
            'Titel.max' => 'De titel mag maximaal 200 karakters bevatten.',
            'sortering.integer' => 'De sortering moet een heel getal zijn.',
            'sortering.min' => 'De sortering moet minimaal 0 zijn.',
            'Opmerking.max' => 'De opmerking mag maximaal 255 karakters bevatten.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'TaakId' => 'taak',
            'Titel' => 'titel',
            'sortering' => 'sortering',
            'Opmerking' => 'opmerking',
        ];
    }
}