<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SeoMetadata extends Model
{
    protected $fillable = ['title', 'description', 'focus_keywords', 'canonical_url', 'og_image', 'no_index'];
    protected function casts(): array { return ['no_index' => 'boolean']; }
    public function seoable(): MorphTo { return $this->morphTo(); }
}
