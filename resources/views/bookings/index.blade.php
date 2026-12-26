@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h6 class="section-title text-center text-primary text-uppercase">Your Stays</h6>
            <h1>My Bookings</h1>
        </div>
        @include('layouts._alerts')
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Guests</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td>{{ $booking->room->title }}<br><small class="text-muted">{{ $booking->room->property->name }}</small></td>
                        <td class="text-nowrap">{{ $booking->check_in_date->format('d M Y') }}</td>
                        <td class="text-nowrap">{{ $booking->check_out_date->format('d M Y') }}</td>
                        <td>{{ $booking->guests }}</td>
                        <td>${{ number_format($booking->total_price, 2) }}</td>
                        <td>@include('bookings._status', ['status' => $booking->status])</td>
                        <td class="text-nowrap">
                            <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-primary">View</a>
                            @if ($booking->isCancellable())
                            @include('bookings._cancel_form', ['booking' => $booking, 'buttonClass' => 'btn btn-sm btn-danger'])
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center">You have no bookings yet. <a href="{{ route('pages.room_index') }}">Browse rooms</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $bookings->links() }}
    </div>
</div>
@endsection
