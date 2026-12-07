<?php

namespace App\Http\Requests;

use App\Models\Application;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'academic_track_id' => ['required', 'exists:academic_tracks,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'surname' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'other_names' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', Rule::in(['Male', 'Female'])],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'nationality' => ['required', 'string', 'max:100'],
            'state_of_origin' => ['required', 'string', 'max:100'],
            'lga' => ['required', 'string', 'max:100'],
            'sector_background' => ['required', Rule::in(Application::SECTORS)],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'current_rank' => ['nullable', 'string', 'max:255'],
            'highest_qualification' => ['required', 'string', 'max:255'],
            'institution_attended' => ['required', 'string', 'max:255'],
            'graduation_year' => ['required', 'string', 'max:16'],
            'cgpa_or_grade' => ['required', 'string', 'max:64'],
            'nysc_status' => ['required', 'string', 'max:64'],
            'declaration_accepted' => ['sometimes', 'accepted'],
            'action_mode' => ['required', Rule::in(['draft', 'submit'])],
            'documents.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'document_types.*' => ['nullable', 'string'],
        ];
    }
}
