<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Support\HtmlSanitizer;

class Post extends Model
{
    protected $fillable = ['post_category_id', 'user_id', 'title', 'slug', 'excerpt', 'body', 'featured_image_url', 'image_alt', 'seo_title', 'seo_description', 'is_published', 'published_at'];
    protected function casts(): array { return ['is_published' => 'boolean', 'published_at' => 'datetime']; }
    protected function body(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: fn (?string $value) => HtmlSanitizer::clean($value),
        );
    }
    public function category() { return $this->belongsTo(PostCategory::class, 'post_category_id'); }
    public function author() { return $this->belongsTo(User::class, 'user_id'); }
    public function tags() { return $this->belongsToMany(Tag::class); }
    public function seoMetadata() { return $this->morphOne(SeoMetadata::class, 'seoable'); }
    public function scopePublished($query) { return $query->where('is_published', true)->whereNotNull('published_at')->where('published_at', '<=', now()); }
}
