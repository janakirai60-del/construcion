<?php

namespace App\Models;

use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Project extends Model
{
    public const STATUSES = ['Planned', 'Ongoing', 'Completed', 'On Hold'];

    protected $fillable = [
        'title', 'slug', 'category', 'location', 'description', 'image',
        'gallery', 'client', 'status', 'year', 'budget_display',
        'area_display', 'is_featured', 'sort_order', 'created_by',
        'start_date', 'completion_date', 'is_published', 'published_at',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'year' => 'integer',
            'start_date' => 'date',
            'completion_date' => 'date',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }

            if ($project->is_published === null) {
                $project->is_published = true;
            }

            if ($project->is_published && empty($project->published_at)) {
                $project->published_at = now();
            }
        });

        static::updating(function (Project $project) {
            if ($project->is_published && empty($project->published_at)) {
                $project->published_at = now();
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->published()->where('is_featured', true)->orderBy('sort_order');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->latest('year');
    }

    public function getImageUrlAttribute(): string
    {
        return ImageUploadService::url($this->image, config('mandala.hero_image'));
    }

    public function getGalleryUrlsAttribute(): array
    {
        return array_map(
            fn ($path) => ImageUploadService::url($path),
            $this->gallery ?? []
        );
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Ongoing' => 'bg-gold text-navy',
            'Completed' => 'bg-green-600 text-white',
            'Planned' => 'bg-navy text-white',
            'On Hold' => 'bg-red-600 text-white',
            default => 'bg-navy/10 text-navy',
        };
    }

    public function getTimelineLabelAttribute(): ?string
    {
        if ($this->start_date && $this->completion_date) {
            return ((int) round($this->start_date->diffInMonths($this->completion_date))).' month programme';
        }

        return null;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
