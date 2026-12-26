@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="section-title text-center text-primary text-uppercase">Room Booking</h6>
            <h1>Book <span class="text-primary">{{ $room->title }}</span></h1>
        </div>
        <div class="row g-5">
            <div class="col-lg-5">
                <img class="img-fluid rounded w-100 mb-3" src="{{ $room->roomType->thumbnailUrl() }}" alt="{{ $room->roomType->name }}">
                <h5>{{ $room->property->name }}</h5>
                <p class="mb-1">{{ $room->property->address }}</p>
                <p class="mb-1">{{ $room->roomType->name }}, up to {{ $room->capacity }} guest(s)</p>
                <p class="mb-0"><strong>${{ number_format($room->roomType->price, 2) }}</strong> per night</p>
            </div>
            <div class="col-lg-7">
                <form method="POST" action="{{ route('bookings.store', $room) }}" id="booking-form" data-availability-url="{{ route('bookings.availability', $room) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="check_in_date" class="form-label">Check-in date</label>
                            <input type="date" class="form-control @error('check_in_date') is-invalid @enderror" id="check_in_date" name="check_in_date" min="{{ today()->toDateString() }}" value="{{ old('check_in_date', $stay['check_in_date'] ?? '') }}" required>
                            @error('check_in_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="check_out_date" class="form-label">Check-out date</label>
                            <input type="date" class="form-control @error('check_out_date') is-invalid @enderror" id="check_out_date" name="check_out_date" min="{{ today()->addDay()->toDateString() }}" value="{{ old('check_out_date', $stay['check_out_date'] ?? '') }}" required>
                            @error('check_out_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="guests" class="form-label">Number of guests</label>
                            <input type="number" class="form-control @error('guests') is-invalid @enderror" id="guests" name="guests" min="1" max="{{ $room->capacity }}" value="{{ old('guests', $stay['guests'] ?? 1) }}" required>
                            @error('guests')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <div id="availability" class="alert alert-info mb-0" role="status" aria-live="polite">Choose your dates to see availability and the total price.</div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary py-3 px-5">Send Booking Request</button>
                            <a href="{{ route('pages.room_show', $room) }}" class="btn btn-outline-dark py-3 px-4">Back to room</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('/theme/js/booking-form.js') }}"></script>
@endpush
