<?php

namespace App\Http\Requests;

use App\Services\UserProfileService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        $website = trim((string) $this->input('website', ''));
        if ($website !== '' && !preg_match('~^https?://~i', $website)) {
            $website = 'https://' . $website;
        }

        $this->merge([
            'website' => $website !== '' ? $website : null,
            'full_name' => $this->filled('full_name') ? trim((string) $this->input('full_name')) : null,
            'phone' => $this->filled('phone') ? trim((string) $this->input('phone')) : null,
            'state' => $this->filled('state') ? trim((string) $this->input('state')) : null,
            'city' => $this->filled('city') ? trim((string) $this->input('city')) : null,
            'company' => $this->filled('company') ? trim((string) $this->input('company')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'full_name' => ['nullable', 'string', 'min:2', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[+\d\s().-]{6,25}$/'],
            'countries_id' => ['nullable', 'integer', 'exists:countries,id'],
            'state' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:150'],
            'website' => ['nullable', 'url', 'max:255'],
            'job_role' => ['nullable', 'string', Rule::in(UserProfileService::getJobRoles())],
            'industry' => ['nullable', 'string', Rule::in(UserProfileService::getIndustries())],
            'primary_purpose' => ['nullable', 'string', Rule::in(UserProfileService::getPrimaryPurposes())],
            'team_size' => ['nullable', 'string', Rule::in(UserProfileService::getTeamSizes())],
            'marketing_opt_in' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number (6-25 characters, digits and + - ( ) only).',
            'website.url' => 'Please enter a valid website URL (e.g., https://example.com).',
        ];
    }
}
