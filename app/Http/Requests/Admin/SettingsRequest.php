<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('settings.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:160'],
            'address' => ['required', 'string', 'max:500'],
            'hours' => ['nullable', 'string', 'max:200'],
            'license' => ['nullable', 'string', 'max:200'],
            'hero_image' => ['nullable', 'url', 'max:800'],
            'about_image' => ['nullable', 'url', 'max:800'],
            'facebook' => ['nullable', 'url', 'max:300'],
            'instagram' => ['nullable', 'url', 'max:300'],
            'linkedin' => ['nullable', 'url', 'max:300'],
            'twitter' => ['nullable', 'url', 'max:300'],
            'stats' => ['nullable', 'array', 'max:6'],
            'stats.*.value' => ['required', 'integer', 'min:0', 'max:999999'],
            'stats.*.suffix' => ['nullable', 'string', 'max:3'],
            'stats.*.label' => ['required', 'string', 'max:80'],
        ];
    }
}
