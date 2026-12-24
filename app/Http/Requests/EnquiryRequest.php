<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Brings the visitor back to the form, not the top of the page. */
    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl().'#enquiry';
    }

    public function rules(): array
    {
        return [
            'website' => ['prohibited'], // honeypot: people never see this field
            'project_id' => ['nullable', Rule::exists('projects', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'max:120'],
            'mobile' => ['required', 'regex:/^\+?[0-9\s\-]{8,18}$/'],
            'email' => ['nullable', 'email', 'max:180'],
            'event_type' => ['nullable', Rule::in(array_keys(config('admin.events')))],
            'event_date' => ['nullable', 'date', 'after_or_equal:today'],
            'event_location' => ['nullable', 'string', 'max:200'],
            'required_display' => ['nullable', 'string', 'max:180'],
            'guest_count' => ['nullable', 'integer', 'between:1,100000'],
            'message' => ['nullable', 'string', 'max:3000'],
            'reference_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
