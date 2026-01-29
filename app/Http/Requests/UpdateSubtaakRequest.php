<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubtaakRequest extends FormRequest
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
            'Titel' => 'sometimes|required|string|max:200',
            'IsVoltooid' => 'sometimes|boolean',
            'sortering' => 'sometimes|integer|min:0',
            'Opmerking' => 'nullable|string|max:255',
            'IsActief' => 'sometimes|boolean',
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
            'Titel.required' => 'De titel is verplicht.',
            'Titel.max' => 'De titel mag maximaal 200 karakters bevatten.',
            'IsVoltooid.boolean' => 'IsVoltooid moet waar of onwaar zijn.',
            'sortering.integer' => 'De sortering moet een heel getal zijn.',
            'sortering.min' => 'De sortering moet minimaal 0 zijn.',
            'Opmerking.max' => 'De opmerking mag maximaal 255 karakters bevatten.',
            'IsActief.boolean' => 'IsActief moet waar of onwaar zijn.',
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
            'Titel' => 'titel',
            'IsVoltooid' => 'voltooid',
            'sortering' => 'sortering',
            'Opmerking' => 'opmerking',
            'IsActief' => 'actief',
        ];
    }
}