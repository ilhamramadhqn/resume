<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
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
            'site_name' => ['required', 'string', 'max:80'],
            'site_initials' => ['required', 'string', 'max:4'],
            'site_tagline' => ['nullable', 'string', 'max:300'],
            'footer_note' => ['nullable', 'string', 'max:120'],
            'contact_recipient_email' => ['nullable', 'email', 'max:160'],
        ];
    }
}
