<x-mail::table>
| Booking | #{{ $booking->id }} |
| :--- | :--- |
| Room | {{ $booking->room->title }} ({{ $booking->room->roomType->name }}) |
| Check-in | {{ $booking->check_in_date->format('D, d M Y') }} |
| Check-out | {{ $booking->check_out_date->format('D, d M Y') }} |
| Nights | {{ $booking->nights() }} |
| Guests | {{ $booking->guests }} |
| Total price | ${{ $booking->total_price }} |
| Status | {{ $booking->status->label() }} |
</x-mail::table>
