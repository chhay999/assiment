<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Tells the customer the booking was declined.
 */
class BookingDeclined extends Mailable
{
    public function __construct(public Booking $booking) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your booking request was declined (#'.$this->booking->id.')');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.bookings.declined');
    }
}
