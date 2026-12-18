<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseCategory extends Model
{
    protected $fillable = [
        'name', 'slug', 'legacy_key', 'page_title', 'page_subtitle', 'banner_image',
        'card_description', 'card_image', 'card_badge', 'card_badge_icon', 'card_button_text',
        'menu_label', 'menu_icon', 'show_in_menu',
        'home_label', 'home_description', 'home_image', 'show_on_home',
        'meta_title', 'meta_description', 'meta_keywords', 'og_image',
        'sort_order', 'status',
    ];

    protected $casts = [
        'show_in_menu' => 'boolean',
        'show_on_home' => 'boolean',
        'status' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class)->orderBy('sort_order')->orderBy('id');
    }

    public function activeCourses(): HasMany
    {
        return $this->courses()->where('status', true);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('status', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    public function getUrlAttribute(): string
    {
        return route('courses.category', $this);
    }

    public function getBadgeTextAttribute(): string
    {
        if ($this->card_badge) {
            return $this->card_badge;
        }
        $count = $this->active_courses_count ?? $this->activeCourses()->count();

        return $count.' '.($count === 1 ? 'Course' : 'Courses');
    }
}
