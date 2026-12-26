@extends('layouts.backend')

@section('title', $heading)

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        @include('layouts._alerts')
        @isset($statusCounts)
        <ul class="nav nav-pills mb-4">
            <li class="nav-item">
                <a @class(['nav-link', 'active' => $selectedStatus === null]) href="{{ route('backend.bookings.index') }}">All ({{ $statusCounts->sum() }})</a>
            </li>
            @foreach (App\Enums\BookingStatus::cases() as $status)
            <li class="nav-item">
                <a @class(['nav-link', 'active' => $selectedStatus === $status]) href="{{ route('backend.bookings.index', ['status' => $status->value]) }}">{{ $status->label() }} ({{ $statusCounts->get($status->value, 0) }})</a>
            </li>
            @endforeach
        </ul>
        @endisset
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Guests</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Requested</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td>{{ $booking->user->name }}</td>
                        <td>{{ $booking->room->title }}<br><small class="text-muted">{{ $booking->room->property->name }}</small></td>
                        <td class="text-nowrap">{{ $booking->check_in_date->format('d M Y') }}</td>
                        <td class="text-nowrap">{{ $booking->check_out_date->format('d M Y') }}</td>
                        <td>{{ $booking->guests }}</td>
                        <td>${{ number_format($booking->total_price, 2) }}</td>
                        <td>@include('bookings._status', ['status' => $booking->status])</td>
                        <td class="text-nowrap">{{ $booking->created_at->format('d M Y') }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('backend.bookings.show', $booking) }}" class="btn btn-sm btn-primary">View</a>
                            @if ($booking->status === App\Enums\BookingStatus::Pending && auth()->user()->can('decide', $booking))
                            @include('backend.bookings._decision_forms', ['booking' => $booking, 'buttonSize' => 'btn-sm'])
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center">There are no bookings here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $bookings->links() }}
    </div>
</div>
@endsection
