<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    protected $fillable = [
        'course_category_id', 'title', 'card_title', 'slug', 'legacy_slug', 'duration', 'image', 'banner_image',
        'card_description', 'short_description', 'full_description', 'key_topics', 'modules', 'outcomes',
        'training_mode', 'certification', 'batch_slots', 'location', 'fee', 'is_featured',
        'meta_title', 'meta_description', 'meta_keywords', 'og_image', 'sort_order', 'status',
    ];

    protected $casts = [
        'key_topics' => 'array',
        'modules' => 'array',
        'outcomes' => 'array',
        'is_featured' => 'boolean',
        'status' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('status', true);
    }

    public function getUrlAttribute(): string
    {
        return route('courses.show', [$this->category, $this]);
    }

    public function getDisplayCardTitleAttribute(): string
    {
        return $this->card_title ?: $this->title;
    }
}
