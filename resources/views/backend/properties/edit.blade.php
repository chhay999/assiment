@extends('layouts.backend')

@section('title', 'Edit Property')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        @include('backend.properties._form', [
            'property' => $property,
            'action' => route('properties.update', $property),
            'method' => 'PUT',
        ])
    </div>
</div>
@endsection
