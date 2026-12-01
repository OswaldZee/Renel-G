<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['project_category_id', 'focus_area_id', 'title', 'slug', 'excerpt', 'description', 'location', 'starts_on', 'ends_on', 'status', 'objectives', 'activities', 'beneficiaries', 'outcomes', 'featured_image_url', 'image_alt', 'is_featured', 'published_at'];
    protected function casts(): array { return ['is_featured' => 'boolean', 'published_at' => 'datetime', 'starts_on' => 'date', 'ends_on' => 'date']; }
    public function category() { return $this->belongsTo(ProjectCategory::class, 'project_category_id'); }
    public function focusArea() { return $this->belongsTo(FocusArea::class); }
    public function images() { return $this->hasMany(ProjectImage::class)->orderBy('sort_order'); }
    public function donations() { return $this->hasMany(Donation::class); }
    public function seoMetadata() { return $this->morphOne(SeoMetadata::class, 'seoable'); }
    public function scopePublished($query) { return $query->where('status', '!=', 'draft')->whereNotNull('published_at')->where('published_at', '<=', now()); }
}
