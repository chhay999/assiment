<x-mail::message>
# Booking declined

Hello {{ $booking->user->name }},

Unfortunately **{{ $booking->room->property->name }}** could not accept your booking request. You are welcome to choose other dates or another room.

@include('mail.bookings._details')

<x-mail::button :url="route('pages.room_index')">
Browse other rooms
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
