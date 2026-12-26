<div class="container-fluid booking pb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <form method="GET" action="{{ route('pages.room_index') }}" class="bg-white shadow" style="padding: 35px;">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label for="search_check_in" class="form-label mb-1">Check in</label>
                    <input type="date" class="form-control" id="search_check_in" name="check_in_date" min="{{ today()->toDateString() }}" value="{{ old('check_in_date', request('check_in_date')) }}">
                </div>
                <div class="col-md-3">
                    <label for="search_check_out" class="form-label mb-1">Check out</label>
                    <input type="date" class="form-control" id="search_check_out" name="check_out_date" min="{{ today()->addDay()->toDateString() }}" value="{{ old('check_out_date', request('check_out_date')) }}">
                </div>
                <div @class(['col-md-2' => isset($properties), 'col-md-4' => ! isset($properties)])>
                    <label for="search_guests" class="form-label mb-1">Guests</label>
                    <input type="number" class="form-control" id="search_guests" name="guests" min="1" max="20" placeholder="Any" value="{{ old('guests', request('guests')) }}">
                </div>
                @isset($properties)
                <div class="col-md-2">
                    <label for="search_property" class="form-label mb-1">Hotel</label>
                    <select class="form-select" id="search_property" name="property_id">
                        <option value="">All hotels</option>
                        @foreach ($properties as $property)
                        <option value="{{ $property->id }}" @selected(request('property_id') == $property->id)>{{ $property->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endisset
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </div>
        </form>
    </div>
</div>
