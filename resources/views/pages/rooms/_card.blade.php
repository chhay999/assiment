<div class="room-item shadow rounded overflow-hidden h-100 d-flex flex-column">
    <div class="position-relative">
        <img class="w-100" src="{{ $room->roomType->thumbnailUrl() }}" alt="{{ $room->roomType->name }}" style="height: 240px; object-fit: cover;">
        <small class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-1 px-3 ms-4">${{ number_format($room->roomType->price, 2) }}/Night</small>
    </div>
    <div class="p-4 mt-2 d-flex flex-column flex-grow-1">
        <div class="d-flex justify-content-between mb-2">
            <h5 class="mb-0">{{ $room->title }}</h5>
            <div class="ps-2 text-nowrap" title="{{ $room->roomType->star }} stars">
                @for ($star = 0; $star < $room->roomType->star; $star++)
                <small class="fa fa-star text-primary"></small>
                @endfor
            </div>
        </div>
        <p class="mb-2"><i class="fa fa-hotel text-primary me-2"></i>{{ $room->property->name }}</p>
        <div class="d-flex mb-3">
            <small class="border-end me-3 pe-3"><i class="fa fa-bed text-primary me-2"></i>{{ $room->roomType->name }}</small>
            <small><i class="fa fa-user text-primary me-2"></i>{{ $room->capacity }} guest(s)</small>
        </div>
        @if ($room->roomType->description)
        <p class="text-body mb-3">{{ Str::limit($room->roomType->description, 110) }}</p>
        @endif
        <div class="d-flex justify-content-between mt-auto">
            <a class="btn btn-sm btn-primary rounded py-2 px-4" href="{{ route('pages.room_show', [$room, ...$stay]) }}">View Detail</a>
            @if (auth()->guest() || auth()->user()->isCustomer())
            <a class="btn btn-sm btn-dark rounded py-2 px-4" href="{{ route('bookings.create', [$room, ...$stay]) }}">Book Now</a>
            @endif
        </div>
    </div>
</div>
