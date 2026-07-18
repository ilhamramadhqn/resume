<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExperienceRequest extends FormRequest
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
            'company' => ['required', 'string', 'max:160'],
            'location' => ['nullable', 'string', 'max:160'],
            'position' => ['required', 'string', 'max:160'],
            'employment_type' => ['required', Rule::in(['Full-time', 'Part-time', 'Contract', 'Freelance', 'Internship'])],
            'start_date' => ['required', 'date'],
            'end_date' => [Rule::requiredIf(! $this->boolean('is_current')), 'nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['required', 'boolean'],
            'description' => ['required', 'array', 'min:1'],
            'description.*' => ['required', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_published' => ['required', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $description = $this->input('description');
        if (is_string($description)) {
            $description = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $description))));
        }

        $this->merge([
            'description' => $description,
            'is_current' => $this->boolean('is_current'),
            'is_published' => $this->boolean('is_published'),
            'end_date' => $this->boolean('is_current') ? null : $this->input('end_date'),
        ]);
    }
}
