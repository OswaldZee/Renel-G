<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['person_name', 'attribution', 'quote', 'image_url', 'is_published'];
    protected function casts(): array { return ['is_published' => 'boolean']; }
    public function seoMetadata() { return $this->morphOne(SeoMetadata::class, 'seoable'); }
}
