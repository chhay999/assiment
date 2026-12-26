<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Confirms to the customer that the request was received.
 */
class BookingRequested extends Mailable
{
    public function __construct(public Booking $booking) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'We received your booking request (#'.$this->booking->id.')');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.bookings.requested');
    }
}
