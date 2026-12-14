<?php

namespace App\Http\Requests;

use App\Http\Traits\ProtectsAgainstSpam;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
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
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], $this->spamRules());
    }

    public function messages(): array
    {
        return [
            'company_website.prohibited' => 'Your submission could not be verified. Please try again.',
            'phone.regex' => 'Please enter a valid phone number.',
        ];
    }
}
