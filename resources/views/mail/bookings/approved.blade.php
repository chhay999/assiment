<x-mail::message>
# Booking approved

Hello {{ $booking->user->name }},

Good news! **{{ $booking->room->property->name }}** has approved your booking. We look forward to your stay.

@include('mail.bookings._details')

<x-mail::button :url="route('bookings.show', $booking)">
View my booking
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
