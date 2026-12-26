@extends('layouts.app')

@section('header')
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('theme/img/carousel-1.jpg') }}');">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="display-3 text-white mb-3">About Us</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="{{ route('pages.home') }}">Home</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">About</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h6 class="section-title text-start text-primary text-uppercase">About Us</h6>
                <h1 class="mb-4">Welcome to <span class="text-primary text-uppercase">Hotelier</span></h1>
                <p class="mb-4">Discover comfortable rooms and thoughtful services for your stay. Browse our room options and services, or contact us with questions.</p>
                <a class="btn btn-primary py-3 px-5" href="{{ route('pages.room_index') }}">Explore Rooms</a>
            </div>
            <div class="col-lg-6">
                <img class="img-fluid rounded" src="{{ asset('theme/img/about-1.jpg') }}" alt="Hotel interior">
            </div>
        </div>
    </div>
</div>
@endsection
