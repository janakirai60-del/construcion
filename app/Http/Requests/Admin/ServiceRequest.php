<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('services.manage') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        if (empty($this->input('slug')) && $this->filled('name')) {
            $merge['slug'] = Str::slug($this->input('name'));
        }

        if ($this->has('features_text')) {
            $merge['features'] = array_values(array_filter(array_map(
                fn ($line) => trim($line),
                explode("\n", (string) $this->input('features_text', ''))
            )));
        }

        if ($merge) {
            $this->merge($merge);
        }
    }

    public function rules(): array
    {
        $service = $this->route('service');

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('services', 'slug')->ignore($service?->id)],
            'short_description' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:20000'],
            'icon' => ['nullable', 'string', Rule::in(['building', 'drafting', 'tools', 'crane', 'interior', 'clipboard'])],
            'image' => ['nullable', 'url', 'max:500'],
            'image_upload' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
