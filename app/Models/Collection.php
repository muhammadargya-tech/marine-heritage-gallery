<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Collection extends Model
{
    public const CATEGORIES = ['artifact', 'navigation', 'numismatics', 'other'];

    protected $fillable = [
        'title_id',
        'title_en',
        'category',
        'description_id',
        'description_en',
        'image_path',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function title(): string
    {
        return app()->getLocale() === 'en' ? $this->title_en : $this->title_id;
    }

    public function description(): string
    {
        return app()->getLocale() === 'en' ? $this->description_en : $this->description_id;
    }

    public function categoryLabel(): string
    {
        return __('messages.koleksi.categories.'.$this->category);
    }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        if (str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function hasUploadedImage(): bool
    {
        return ! str_starts_with($this->image_path, 'http://')
            && ! str_starts_with($this->image_path, 'https://')
            && ! str_starts_with($this->image_path, 'images/');
    }
}
