<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = ['name', 'website_url', 'logo_url', 'sort_order', 'is_published'];
    protected function casts(): array { return ['is_published' => 'boolean']; }
    public function seoMetadata() { return $this->morphOne(SeoMetadata::class, 'seoable'); }
}
