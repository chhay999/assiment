<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
    @method($method)
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Property name</label>
            <input type="text" class="form-control" id="name" name="name" maxlength="150" value="{{ old('name', $property?->name) }}" required>
            @error('name')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control" id="address" name="address" maxlength="255" value="{{ old('address', $property?->address) }}" required>
            @error('address')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        @if (auth()->user()->isAdmin())
        <div class="col-md-6">
            <label for="owner_id" class="form-label">Owner</label>
            <select class="form-select" id="owner_id" name="owner_id" required>
                <option value="">Select an owner</option>
                @foreach ($owners as $owner)
                <option value="{{ $owner->id }}" @selected(old('owner_id', $property?->owner_id) == $owner->id)>{{ $owner->name }} ({{ $owner->email }})</option>
                @endforeach
            </select>
            @if ($owners->isEmpty())
            <div class="form-text">There are no property owners yet. <a href="{{ route('users.index') }}">Give a user that role first.</a></div>
            @endif
            @error('owner_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        @endif
        <div class="col-12">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $property?->description) }}</textarea>
            @error('description')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary">Back to list</a>
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </div>
</form>
