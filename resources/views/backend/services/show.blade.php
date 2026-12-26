@extends('layouts.backend')

@section('title', 'Services')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <h1 class="mb-4">{{ $service->title }}</h1>
        <p><strong>Icon:</strong> {{ $service->icon }}</p>
        <p>{{ $service->description }}</p>
        <a href="{{ route('services.edit', $service) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Back to list</a>
    </div>
</div>
@endsection
