@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        @include('layouts._alerts')
        <div class="row g-5">
            <div class="col-lg-7">
                <img class="img-fluid rounded w-100" src="{{ $room->roomType->thumbnailUrl() }}" alt="{{ $room->roomType->name }}">
            </div>
            <div class="col-lg-5">
                <h6 class="section-title text-start text-primary text-uppercase">{{ $room->property->name }}</h6>
                <h1 class="mb-2">{{ $room->title }}</h1>
                <div class="mb-3" title="{{ $room->roomType->star }} stars">
                    @for ($star = 0; $star < $room->roomType->star; $star++)
                    <small class="fa fa-star text-primary"></small>
                    @endfor
                </div>
                <h4 class="text-primary mb-4">${{ number_format($room->roomType->price, 2) }} <small class="text-body fs-6">per night</small></h4>
                <ul class="list-unstyled mb-4">
                    <li class="mb-2"><i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $room->property->address }}</li>
                    <li class="mb-2"><i class="fa fa-bed text-primary me-2"></i>{{ $room->roomType->name }}</li>
                    <li class="mb-2"><i class="fa fa-building text-primary me-2"></i>{{ $room->floor }}</li>
                    <li class="mb-2"><i class="fa fa-user text-primary me-2"></i>Up to {{ $room->capacity }} guest(s)</li>
                </ul>
                @if (auth()->guest() || auth()->user()->isCustomer())
                <a href="{{ route('bookings.create', [$room, ...$stay]) }}" class="btn btn-primary py-3 px-5">Book Now</a>
                @endif
                <a href="{{ route('pages.room_index', $stay) }}" class="btn btn-outline-dark py-3 px-4">All rooms</a>
            </div>
        </div>
        <div class="row g-5 mt-1">
            @if ($room->roomType->description)
            <div class="col-md-6">
                <h4>About this room</h4>
                <p class="mb-0">{{ $room->roomType->description }}</p>
            </div>
            @endif
            @if ($room->roomType->accessories)
            <div class="col-md-6">
                <h4>Included</h4>
                <ul class="mb-0">
                    @foreach ($room->roomType->accessories as $name => $value)
                    <li>{{ $name }}{{ $value !== null ? ': '.$value : '' }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            @if ($room->property->description)
            <div class="col-md-6">
                <h4>About {{ $room->property->name }}</h4>
                <p class="mb-0">{{ $room->property->description }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
