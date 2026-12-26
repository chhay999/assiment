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
            <h6 class="section-title text-center text-primary text-uppercase">Our Services</h6>
            <h1 class="mb-5">Room Type Management</h1>
        </div>
        @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if ($errors->has('roomType'))
        <div class="alert alert-danger">{{ $errors->first('roomType') }}</div>
        @endif
        <div class="row g-4">
            <table class="table table-bordered table-responsive">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Thumbnail</th>
                        <th>Price</th>
                        <th>Name</th>
                        <th>Star</th>
                        <th>Accessories</th>
                        <th>Description</th>
                        <th>
                            <a href="{{ route('room-types.create') }}" class="btn btn-primary">
                                + New
                            </a>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roomTypes as $roomType)
                    <tr>
                        <td>{{ $roomType->id }}</td>
                        <td><img src="{{ $roomType->thumbnailUrl() }}" alt="{{ $roomType->name }}" width="100"></td>
                        <td>{{ $roomType->price }}</td>
                        <td>{{ $roomType->name }}</td>
                        <td>{{ $roomType->star }}</td>
                        <td>
                            <ul class="mb-0">
                                @forelse ($roomType->accessories as $key => $value)
                                <li>
                                    <strong>{{ $key }}:</strong> {{ $value ?? 'N/A' }}
                                </li>
                                @empty
                                <li>No items found.</li>
                                @endforelse
                            </ul>
                        </td>
                        <td>{{ $roomType->description }}</td>
                        <td>
                            <a href="{{ route('room-types.show', $roomType) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('room-types.edit', $roomType) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form method="POST" action="{{ route('room-types.destroy', $roomType) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Delete this room type?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No room types have been added.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $roomTypes->links() }}
        </div>
    </div>
</div>
<!-- Service End -->

@endsection