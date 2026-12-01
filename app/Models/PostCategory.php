<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostCategory extends Model
{
    protected $fillable = ['name', 'slug'];
    public function posts() { return $this->hasMany(Post::class); }
    public function seoMetadata() { return $this->morphOne(SeoMetadata::class, 'seoable'); }
}
