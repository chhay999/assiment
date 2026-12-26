@extends('layouts.backend')

@section('title', 'Rooms')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h6 class="section-title text-center text-primary text-uppercase">Hotel Inventory</h6>
            <h1 class="mb-3">Create Room</h1>
        </div>
        @include('backend.rooms._form', [
            'room' => null,
            'action' => route('rooms.store'),
            'method' => 'POST',
        ])
    </div>
</div>
@endsection
