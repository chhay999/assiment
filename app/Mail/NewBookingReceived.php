<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Tells the property owner about a new request.
 */
class NewBookingReceived extends Mailable
{
    public function __construct(public Booking $booking) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New booking request (#'.$this->booking->id.')');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.bookings.new_booking');
    }
}
