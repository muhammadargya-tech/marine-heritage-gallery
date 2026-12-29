<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminReservationAlert extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param array<int,string> $lines
     */
    public function __construct(
        public string $subjectLine,
        public string $title,
        public array $lines,
        public ?string $actionUrl = null,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->subjectLine);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.admin-reservation-alert');
    }
}
