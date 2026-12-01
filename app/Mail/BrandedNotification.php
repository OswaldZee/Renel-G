<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BrandedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $emailView, public array $emailData, public string $subjectLine) {}

    public function build(): static
    {
        return $this->subject($this->subjectLine)->view($this->emailView, $this->emailData);
    }
}
