<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategorieRequest extends FormRequest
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
            'Naam' => 'sometimes|required|string|max:120',
            'kleur_hex' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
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
            'Naam.required' => 'De naam is verplicht.',
            'Naam.max' => 'De naam mag maximaal 120 karakters bevatten.',
            'kleur_hex.regex' => 'De kleur moet een geldig hex-formaat hebben (bijv. #FF0000 of #F00).',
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
            'Naam' => 'naam',
            'kleur_hex' => 'kleur',
            'Opmerking' => 'opmerking',
            'IsActief' => 'actief',
        ];
    }
}