@extends('layouts.app')

@section('header')
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('theme/img/carousel-1.jpg') }}');">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="display-3 text-white mb-3">Contact Us</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="{{ route('pages.home') }}">Home</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Contact</li>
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
            <h6 class="section-title text-center text-primary text-uppercase">Get In Touch</h6>
            <h1 class="mb-3">Contact Us</h1>
            <p>This contact form is a demo and does not send or store messages.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form method="POST" action="{{ route('pages.contact') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Your name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required maxlength="100">
                            @error('name')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Your email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required maxlength="255">
                            @error('email')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" value="{{ old('subject') }}" required maxlength="150">
                            @error('subject')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
                            @error('message')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 text-center">
                            <button class="btn btn-primary py-3 px-5" type="submit">Submit Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
