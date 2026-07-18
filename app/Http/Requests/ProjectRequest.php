<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:180'],
            'company' => ['nullable', 'string', 'max:180'],
            'role' => ['nullable', 'string', 'max:160'],
            'completed_at' => ['nullable', 'date'],
            'short_description' => ['required', 'string', 'max:600'],
            'description' => ['required', 'array', 'min:1'],
            'description.*' => ['required', 'string', 'max:1200'],
            'technology_stack' => ['nullable', 'array'],
            'technology_stack.*' => ['string', 'max:80'],
            'thumbnail_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:ratio=8/5', 'max:5120'],
            'demo_url' => ['nullable', 'url:http,https', 'max:500'],
            'github_url' => ['nullable', 'url:http,https', 'max:500'],
            'is_featured' => ['required', 'boolean'],
            'is_published' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $description = $this->input('description');
        $stack = $this->input('technology_stack');
        if (is_string($description)) {
            $description = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $description))));
        }
        if (is_string($stack)) {
            $stack = array_values(array_filter(array_map('trim', explode(',', $stack))));
        }
        $this->merge([
            'description' => $description,
            'technology_stack' => $stack,
            'is_featured' => $this->boolean('is_featured'),
            'is_published' => $this->boolean('is_published'),
        ]);
    }
}
