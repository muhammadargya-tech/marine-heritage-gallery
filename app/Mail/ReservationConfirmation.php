<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Models\RoomBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation|RoomBooking $reservation)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('messages.email.confirmation.subject'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reservation-confirmation',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
