@extends('layouts.backend')

@section('title', 'Rooms')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <h1 class="mb-4">Room {{ $room->title }}</h1>
        <p><strong>Property:</strong> {{ $room->property?->name ?? 'Not assigned' }}</p>
        <p><strong>Room type:</strong> {{ $room->roomType?->name ?? 'Unavailable' }}</p>
        <p><strong>Floor:</strong> {{ $room->floor }}</p>
        <p><strong>Capacity:</strong> {{ $room->capacity }} guest(s)</p>
        <a href="{{ route('rooms.edit', $room) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">Back to list</a>
    </div>
</div>
@endsection
