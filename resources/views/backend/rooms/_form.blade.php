<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
    @method($method)
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            <label for="property_id" class="form-label">Property</label>
            <select class="form-select" id="property_id" name="property_id" required>
                <option value="">Select a property</option>
                @foreach ($properties as $property)
                <option value="{{ $property->id }}" @selected(old('property_id', $room?->property_id) == $property->id)>
                    {{ $property->name }}
                </option>
                @endforeach
            </select>
            @if ($properties->isEmpty())
            <div class="form-text">There are no properties yet. <a href="{{ route('properties.create') }}">Add one first.</a></div>
            @endif
            @error('property_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="title" class="form-label">Room name or number</label>
            <input type="text" class="form-control" id="title" name="title" maxlength="255" value="{{ old('title', $room?->title) }}" required>
            @error('title')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="room_type_id" class="form-label">Room type</label>
            <select class="form-select" id="room_type_id" name="room_type_id" required>
                <option value="">Select a room type</option>
                @foreach ($roomTypes as $roomType)
                <option value="{{ $roomType->id }}" @selected(old('room_type_id', $room?->room_type_id) == $roomType->id)>
                    {{ $roomType->name }}
                </option>
                @endforeach
            </select>
            @error('room_type_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="floor" class="form-label">Floor</label>
            <input type="text" class="form-control" id="floor" name="floor" maxlength="255" value="{{ old('floor', $room?->floor ?? 'Ground Floor') }}" required>
            @error('floor')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="capacity" class="form-label">Capacity (guests)</label>
            <input type="number" class="form-control" id="capacity" name="capacity" min="1" max="20" value="{{ old('capacity', $room?->capacity ?? 2) }}" required>
            @error('capacity')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">Back to list</a>
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </div>
</form>
