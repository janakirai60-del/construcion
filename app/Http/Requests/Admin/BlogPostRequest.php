<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('blog.manage') ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (empty($this->input('slug')) && $this->filled('title')) {
            $this->merge(['slug' => Str::slug($this->input('title'))]);
        }
    }

    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('blog_posts', 'slug')->ignore($post?->id)],
            'excerpt' => ['required', 'string', 'max:400'],
            'content' => ['required', 'string', 'min:50', 'max:60000'],
            'image' => ['nullable', 'url', 'max:500'],
            'image_upload' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
            'category' => ['required', 'string', 'max:80'],
            'author' => ['nullable', 'string', 'max:120'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
