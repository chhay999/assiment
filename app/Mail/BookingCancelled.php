<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Tells the property owner and the admins about a cancellation.
 */
class BookingCancelled extends Mailable
{
    public function __construct(public Booking $booking) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'A booking was cancelled (#'.$this->booking->id.')');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.bookings.cancelled');
    }
}
