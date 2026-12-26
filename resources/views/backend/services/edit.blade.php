@extends('layouts.backend')

@section('title', 'Services')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center">
            <h6 class="section-title text-center text-primary text-uppercase">Services</h6>
            <h1 class="mb-5">Edit Service</h1>
        </div>
        @include('backend.services._form', [
            'service' => $service,
            'action' => route('services.update', $service),
            'method' => 'PUT',
        ])
    </div>
</div>
@endsection
