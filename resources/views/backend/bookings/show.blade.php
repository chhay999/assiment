@extends('layouts.backend')

@section('title', 'Booking Details')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <h2 class="mb-4">Booking #{{ $booking->id }}</h2>
        @include('layouts._alerts')
        @include('bookings._details', ['booking' => $booking])
        <h4>Customer</h4>
        <table class="table table-bordered mb-4">
            <tbody>
                <tr><th scope="row" class="w-25">Name</th><td>{{ $booking->user->name }}</td></tr>
                <tr><th scope="row">Email</th><td>{{ $booking->user->email }}</td></tr>
                <tr><th scope="row">Phone</th><td>{{ $booking->user->phone ?? 'Not provided' }}</td></tr>
            </tbody>
        </table>
        @if (auth()->user()->isAdmin())
        <p><strong>Property owner:</strong> {{ $booking->room->property->owner->name }} ({{ $booking->room->property->owner->email }})</p>
        @endif
        @if ($booking->status === App\Enums\BookingStatus::Pending && auth()->user()->can('decide', $booking))
        @include('backend.bookings._decision_forms', ['booking' => $booking, 'buttonSize' => ''])
        @endif
        @if (auth()->user()->isAdmin())
        <a href="{{ route('backend.bookings.index') }}" class="btn btn-outline-secondary">Back to all bookings</a>
        @else
        <a href="{{ route('backend.bookings.requests') }}" class="btn btn-outline-secondary">Booking requests</a>
        <a href="{{ route('backend.bookings.history') }}" class="btn btn-outline-secondary">Booking history</a>
        @endif
    </div>
</div>
@endsection
