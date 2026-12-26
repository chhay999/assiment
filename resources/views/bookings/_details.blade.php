<table class="table table-bordered mb-4">
    <tbody>
        <tr><th scope="row" class="w-25">Status</th><td>@include('bookings._status', ['status' => $booking->status])</td></tr>
        <tr><th scope="row">Property</th><td>{{ $booking->room->property->name }}<br><small class="text-muted">{{ $booking->room->property->address }}</small></td></tr>
        <tr><th scope="row">Room</th><td>{{ $booking->room->title }} ({{ $booking->room->roomType->name }}, {{ $booking->room->floor }})</td></tr>
        <tr><th scope="row">Check-in</th><td>{{ $booking->check_in_date->format('D, d M Y') }}</td></tr>
        <tr><th scope="row">Check-out</th><td>{{ $booking->check_out_date->format('D, d M Y') }}</td></tr>
        <tr><th scope="row">Nights</th><td>{{ $booking->nights() }}</td></tr>
        <tr><th scope="row">Guests</th><td>{{ $booking->guests }}</td></tr>
        <tr><th scope="row">Total price</th><td>${{ number_format($booking->total_price, 2) }}</td></tr>
        <tr><th scope="row">Requested on</th><td>{{ $booking->created_at->format('d M Y H:i') }}</td></tr>
    </tbody>
</table>
