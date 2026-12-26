@extends('layouts.backend')

@section('title', 'Room Types')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center">
            <h6 class="section-title text-center text-primary text-uppercase">Room Types</h6>
            <h1 class="mb-5">Edit {{ $roomType->name }}</h1>
        </div>
        @include('backend.room_types._form', [
            'roomType' => $roomType,
            'action' => route('room-types.update', $roomType),
            'method' => 'PUT',
        ])
    </div>
</div>
@endsection
