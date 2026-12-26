@extends('layouts.app')

@section('header')
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('theme/img/carousel-1.jpg') }}');">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="display-3 text-white mb-3">Thank You</h1>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container-xxl py-5 text-center">
    <div class="container">
        <h2>Your message has been received.</h2>
        <p class="mb-4">This demo confirms submissions but does not deliver or store messages.</p>
        <a class="btn btn-primary py-3 px-5" href="{{ route('pages.home') }}">Return Home</a>
    </div>
</div>
@endsection
