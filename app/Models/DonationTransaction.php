<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationTransaction extends Model
{
    protected $fillable = ['donation_id', 'gateway', 'reference', 'status', 'amount', 'currency', 'gateway_response', 'verified_at'];
    protected function casts(): array { return ['amount' => 'decimal:2', 'gateway_response' => 'array', 'verified_at' => 'datetime']; }
    public function donation() { return $this->belongsTo(Donation::class); }
}
