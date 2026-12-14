<?php

namespace App\Http\Requests\Admin;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('projects.manage') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        if (empty($this->input('slug')) && $this->filled('title')) {
            $merge['slug'] = Str::slug($this->input('title'));
        }

        if ($this->has('gallery_text')) {
            $merge['gallery'] = array_values(array_filter(array_map(
                fn ($line) => trim($line),
                explode("\n", (string) $this->input('gallery_text', ''))
            )));
        }

        if ($merge) {
            $this->merge($merge);
        }
    }

    public function rules(): array
    {
        $project = $this->route('project');

        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('projects', 'slug')->ignore($project?->id)],
            'category' => ['required', 'string', 'max:80'],
            'location' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:20000'],
            'image' => ['nullable', 'url', 'max:500'],
            'image_upload' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['url', 'max:500'],
            'gallery_uploads' => ['nullable', 'array', 'max:10'],
            'gallery_uploads.*' => ['image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
            'gallery_existing' => ['nullable', 'array'],
            'gallery_existing.*' => ['string', 'max:500'],
            'gallery_remove' => ['nullable', 'array'],
            'gallery_remove.*' => ['string', 'max:500'],
            'client' => ['nullable', 'string', 'max:160'],
            'status' => ['required', Rule::in(Project::STATUSES)],
            'start_date' => ['nullable', 'date'],
            'completion_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:'.(now()->year + 2)],
            'budget_display' => ['nullable', 'string', 'max:60'],
            'area_display' => ['nullable', 'string', 'max:60'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    public function messages(): array
    {
        return [
            'completion_date.after_or_equal' => 'The completion date must be on or after the start date.',
            'gallery_uploads.max' => 'You can upload at most 10 gallery images at a time.',
        ];
    }
}
