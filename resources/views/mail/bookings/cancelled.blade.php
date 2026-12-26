<x-mail::message>
# Booking cancelled

Hello,

**{{ $booking->user->name }}** has cancelled their booking at **{{ $booking->room->property->name }}**. The room is available again for these dates.

@include('mail.bookings._details')

<x-mail::button :url="route('backend.bookings.show', $booking)">
View the booking
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
