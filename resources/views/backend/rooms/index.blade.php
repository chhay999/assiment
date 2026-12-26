@extends('layouts.backend')

@section('title', 'Rooms')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h6 class="section-title text-center text-primary text-uppercase">Hotel Inventory</h6>
            <h1 class="mb-3">Room Management</h1>
            <a href="{{ route('rooms.create') }}" class="btn btn-primary">+ New Room</a>
        </div>
        @include('layouts._alerts')
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Room</th>
                        <th>Property</th>
                        <th>Room type</th>
                        <th>Floor</th>
                        <th>Capacity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                    <tr>
                        <td>{{ $room->id }}</td>
                        <td>{{ $room->title }}</td>
                        <td>{{ $room->property?->name ?? 'Not assigned' }}</td>
                        <td>{{ $room->roomType?->name ?? 'Unavailable' }}</td>
                        <td>{{ $room->floor }}</td>
                        <td>{{ $room->capacity }}</td>
                        <td>
                            <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form method="POST" action="{{ route('rooms.destroy', $room) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this room?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">No rooms have been added.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $rooms->links() }}
        </div>
    </div>
</div>
@endsection
