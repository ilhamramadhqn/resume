<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EducationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'institution' => ['required', 'string', 'max:180'],
            'location' => ['nullable', 'string', 'max:160'],
            'degree' => ['required', 'string', 'max:160'],
            'field_of_study' => ['nullable', 'string', 'max:160'],
            'start_year' => ['required', 'integer', 'between:1950,2100'],
            'end_year' => ['nullable', 'integer', 'gte:start_year', 'max:2100'],
            'gpa' => ['nullable', 'numeric', 'between:0,4'],
            'coursework' => ['nullable', 'array'],
            'coursework.*' => ['string', 'max:120'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_published' => ['required', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $coursework = $this->input('coursework');
        if (is_string($coursework)) {
            $coursework = array_values(array_filter(array_map('trim', explode(',', $coursework))));
        }
        $this->merge(['coursework' => $coursework, 'is_published' => $this->boolean('is_published')]);
    }
}
