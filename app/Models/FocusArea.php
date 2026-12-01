<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FocusArea extends Model
{
    protected $fillable = ['title', 'slug', 'introduction', 'challenges', 'interventions', 'outcomes', 'image_url', 'is_published', 'sort_order'];
    protected function casts(): array { return ['is_published' => 'boolean']; }
    public function projects() { return $this->hasMany(Project::class); }
    public function seoMetadata() { return $this->morphOne(SeoMetadata::class, 'seoable'); }
}
