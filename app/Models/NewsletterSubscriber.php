<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = ['email', 'unsubscribe_token', 'consent_at', 'unsubscribed_at'];
    protected function casts(): array { return ['consent_at' => 'datetime', 'unsubscribed_at' => 'datetime']; }
}
