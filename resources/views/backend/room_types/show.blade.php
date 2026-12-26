@extends('layouts.backend')

@section('title', 'Room Types')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <h1 class="mb-4">{{ $roomType->name }}</h1>
        <img src="{{ $roomType->thumbnailUrl() }}" alt="{{ $roomType->name }}" class="img-fluid mb-4" style="max-height: 320px;">
        <p><strong>Price per night:</strong> {{ $roomType->price }}</p>
        <p><strong>Stars:</strong> {{ $roomType->star }}</p>
        <p><strong>Description:</strong> {{ $roomType->description }}</p>
        <h2 class="h5">Accessories</h2>
        <ul>
            @forelse ($roomType->accessories as $key => $value)
            <li>{{ $key }}: {{ $value ?? 'N/A' }}</li>
            @empty
            <li>No accessories listed.</li>
            @endforelse
        </ul>
        <a href="{{ route('room-types.edit', $roomType) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('room-types.index') }}" class="btn btn-outline-secondary">Back to list</a>
    </div>
</div>
@endsection
