<x-mail::message>
# Booking request received

Hello {{ $booking->user->name }},

Thank you for your booking request at **{{ $booking->room->property->name }}**. It is now **pending** until the property responds. We will email you as soon as it does.

@include('mail.bookings._details')

<x-mail::button :url="route('bookings.show', $booking)">
View my booking
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
