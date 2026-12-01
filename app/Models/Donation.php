<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = ['donor_id', 'project_id', 'checkout_email', 'amount', 'currency', 'frequency', 'purpose', 'gateway', 'reference', 'status', 'is_anonymous', 'verified_at'];
    protected function casts(): array { return ['amount' => 'decimal:2', 'is_anonymous' => 'boolean', 'verified_at' => 'datetime']; }
    public function donor() { return $this->belongsTo(Donor::class); }
    public function project() { return $this->belongsTo(Project::class); }
    public function transactions() { return $this->hasMany(DonationTransaction::class); }
}
