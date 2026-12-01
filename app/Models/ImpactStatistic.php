<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImpactStatistic extends Model
{
    protected $fillable = ['label', 'value', 'suffix', 'context', 'sort_order', 'is_published'];
    protected function casts(): array { return ['is_published' => 'boolean']; }
}
