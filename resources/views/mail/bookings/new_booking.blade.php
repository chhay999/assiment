<x-mail::message>
# New booking request

Hello {{ $booking->room->property->owner->name }},

**{{ $booking->user->name }}** has requested a room at **{{ $booking->room->property->name }}**. Please approve or decline the request.

@include('mail.bookings._details')

<x-mail::button :url="route('backend.bookings.show', $booking)">
Review the request
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
