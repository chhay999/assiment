@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <h1 class="mb-4">Booking #{{ $booking->id }}</h1>
        @include('layouts._alerts')
        @include('bookings._details', ['booking' => $booking])
        @if ($booking->isCancellable())
        @include('bookings._cancel_form', ['booking' => $booking, 'buttonClass' => 'btn btn-danger'])
        @endif
        <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">Back to my bookings</a>
    </div>
</div>
@endsection
