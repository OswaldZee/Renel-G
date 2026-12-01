<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['name', 'items'];

    protected function casts(): array
    {
        return ['items' => 'array'];
    }
}
