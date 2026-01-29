<?php

namespace App\Http\Requests;

use App\Models\Taak;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaakRequest extends FormRequest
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
            'Omschrijving' => 'nullable|string|max:250',
            'CategorieId' => 'nullable|exists:categorieen,Id',
            'Status' => [
                'sometimes',
                Rule::in([Taak::STATUS_TODO, Taak::STATUS_IN_PROGRESS, Taak::STATUS_DONE])
            ],
            'Startdatum' => 'nullable|date',
            'Einddatum' => 'nullable|date|after_or_equal:Startdatum',
            'Prioriteit' => [
                'sometimes',
                Rule::in([Taak::PRIORITY_LAAG, Taak::PRIORITY_NORMAAL, Taak::PRIORITY_HOOG])
            ],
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
            'Omschrijving.max' => 'De omschrijving mag maximaal 250 karakters bevatten.',
            'CategorieId.exists' => 'De geselecteerde categorie bestaat niet.',
            'Status.in' => 'De status moet een van de volgende waarden zijn: todo, in_progress, done.',
            'Startdatum.date' => 'De startdatum moet een geldige datum zijn.',
            'Einddatum.date' => 'De einddatum moet een geldige datum zijn.',
            'Einddatum.after_or_equal' => 'De einddatum moet na of op de startdatum zijn.',
            'Prioriteit.in' => 'De prioriteit moet een van de volgende waarden zijn: laag, normaal, hoog.',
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
            'Omschrijving' => 'omschrijving',
            'CategorieId' => 'categorie',
            'Status' => 'status',
            'Startdatum' => 'startdatum',
            'Einddatum' => 'einddatum',
            'Prioriteit' => 'prioriteit',
            'Opmerking' => 'opmerking',
            'IsActief' => 'actief',
        ];
    }
}