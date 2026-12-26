@extends('layouts.backend')

@section('title', 'Create Property')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        @include('backend.properties._form', [
            'property' => null,
            'action' => route('properties.store'),
            'method' => 'POST',
        ])
    </div>
</div>
@endsection
