@extends('layouts.backend')

@section('title', 'Properties')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-end mb-3">
            <a href="{{ route('properties.create') }}" class="btn btn-primary">+ New Property</a>
        </div>
        @include('layouts._alerts')
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Owner</th>
                        <th>Rooms</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($properties as $property)
                    <tr>
                        <td>{{ $property->id }}</td>
                        <td>{{ $property->name }}</td>
                        <td>{{ $property->address }}</td>
                        <td>{{ $property->owner->name }}</td>
                        <td>{{ $property->rooms_count }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('properties.edit', $property) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form method="POST" action="{{ route('properties.destroy', $property) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this property?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">No properties have been added.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $properties->links() }}
    </div>
</div>
@endsection
