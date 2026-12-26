<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
    @method($method)
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            <label for="icon" class="form-label">Icon class</label>
            <input type="text" class="form-control" id="icon" name="icon" maxlength="100" value="{{ old('icon', $service?->icon) }}" required>
            @error('icon')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" maxlength="150" value="{{ old('title', $service?->title) }}" required>
            @error('title')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="5">{{ old('description', $service?->description) }}</textarea>
            @error('description')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 text-center">
            <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Back to list</a>
            <button class="btn btn-primary py-3" type="submit">Save</button>
        </div>
    </div>
</form>
