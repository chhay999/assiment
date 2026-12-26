@extends('layouts.backend')

@section('title', 'Room Types')

@section('header')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('theme/img/carousel-1.jpg') }}');">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Services</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Services</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->
@endsection

@section('content')
<!-- Service Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Room Types</h6>
            <h1 class="mb-5">Create Room Type</h1>
        </div>
        <div class="row g-4">
            @include('backend.room_types._form', [
                'roomType' => null,
                'accessories' => '',
                'action' => route('room-types.store'),
                'method' => 'POST',
            ])
        </div>
    </div>
</div>
<!-- Service End -->

@endsection