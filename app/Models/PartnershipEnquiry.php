<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnershipEnquiry extends Model
{
    protected $fillable = ['organization', 'name', 'email', 'phone', 'collaboration_type', 'message', 'status', 'internal_notes'];
}
