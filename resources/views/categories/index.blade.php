@extends('layouts.app')

@section('header')
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('theme/img/carousel-1.jpg') }}');">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="display-3 text-white mb-3">Categories</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="{{ route('pages.home') }}">Home</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Categories</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="section-title text-center text-primary text-uppercase">Browse</h6>
            <h1>Categories</h1>
        </div>
        <div class="row g-4">
            @forelse ($categories as $category)
            <div class="col-lg-4 col-md-6">
                <div class="border rounded p-4 h-100">
                    <h2 class="h5">{{ $category->name }}</h2>
                    @if ($category->description)
                    <p class="mb-0">{{ $category->description }}</p>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-12 text-center">No categories are available yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection