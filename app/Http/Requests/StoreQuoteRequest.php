<?php

namespace App\Http\Requests;

use App\Http\Traits\ProtectsAgainstSpam;
use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuoteRequest extends FormRequest
{
    use ProtectsAgainstSpam;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'min:7', 'max:40', 'regex:/^[0-9\s+\-()]+$/'],
            'service_type' => ['required', Rule::in(Service::active()->pluck('name'))],
            'budget_range' => ['required', Rule::in(config('mandala.budget_ranges', []))],
            'location' => ['required', 'string', 'max:160'],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
        ], $this->spamRules());
    }

    public function messages(): array
    {
        return [
            'company_website.prohibited' => 'Your submission could not be verified. Please try again.',
            'phone.regex' => 'Please enter a valid phone number.',
            'message.min' => 'Please describe your project in at least 20 characters so we can quote accurately.',
        ];
    }
}
