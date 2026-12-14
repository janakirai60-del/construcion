<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    public const TYPES = ['project', 'blog', 'gallery'];

    protected $fillable = [
        'name', 'slug', 'type', 'description', 'sort_order',
    ];

    public function scopeForType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type)->orderBy('sort_order')->orderBy('name');
    }

    public static function namesForType(string $type): array
    {
        return static::forType($type)->pluck('name')->all();
    }

    public static function invalidateCache(): void
    {
        Cache::forget('mandala_categories');
    }
}
