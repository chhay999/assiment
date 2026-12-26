@php($roomType = $roomType ?? null)
<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST')
    @method($method)
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            @if ($roomType)
            <img src="{{ $roomType->thumbnailUrl() }}" alt="{{ $roomType->name }}" class="img-thumbnail mb-2" style="max-height: 180px;">
            @endif
            <label for="thumbnail" class="form-label">Room type image {{ $roomType ? '(optional)' : '' }}</label>
            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/webp" {{ $roomType ? '' : 'required' }}>
            @error('thumbnail')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" maxlength="50" value="{{ old('name', $roomType?->name) }}" required>
            @error('name')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="price" class="form-label">Price per night</label>
            <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" value="{{ old('price', $roomType?->price) }}" required>
            @error('price')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="star" class="form-label">Star rating</label>
            <input type="number" class="form-control" id="star" name="star" min="1" max="5" value="{{ old('star', $roomType?->star ?? 4) }}" required>
            @error('star')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label for="accessories" class="form-label">Accessories (for example: Beds:2, Wifi:Yes)</label>
            <textarea class="form-control" id="accessories" name="accessories" rows="4">{{ old('accessories', $accessories) }}</textarea>
            @error('accessories')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $roomType?->description) }}</textarea>
            @error('description')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 text-center">
            <a href="{{ route('room-types.index') }}" class="btn btn-outline-secondary">Back to list</a>
            <button class="btn btn-primary py-3" type="submit">Save</button>
        </div>
    </div>
</form>
