<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'country'];
    public function donations() { return $this->hasMany(Donation::class); }
}
