<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Models\RoomBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Reservation|RoomBooking $reservation,
        public string $status, // approved|rejected
        public ?string $adminNote = null,
    ) {
    }

    public function envelope(): Envelope
    {
        $subject = $this->status === 'approved'
            ? __('messages.email.status.approved_subject')
            : __('messages.email.status.rejected_subject');

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.reservation-status');
    }
}
