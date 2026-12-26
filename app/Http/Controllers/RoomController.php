<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRoomsRequest;
use App\Models\Property;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(SearchRoomsRequest $request): View
    {
        $rooms = Room::query()
            ->bookable()
            ->with(['roomType', 'property'])
            ->when($request->integer('property_id'), fn (Builder $query, int $propertyId) => $query->where('property_id', $propertyId))
            ->when($request->integer('guests'), fn (Builder $query, int $guests) => $query->where('capacity', '>=', $guests))
            ->when($request->checkIn(), fn (Builder $query) => $query->availableBetween($request->checkIn(), $request->checkOut()))
            ->orderBy('title')
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        return view('pages.rooms.index', [
            'rooms' => $rooms,
            'properties' => Property::query()->has('rooms')->orderBy('name')->get(),
            'stay' => $request->only(['check_in_date', 'check_out_date', 'guests']),
        ]);
    }

    public function show(SearchRoomsRequest $request, Room $bookableRoom): View
    {
        return view('pages.rooms.show', [
            'room' => $bookableRoom,
            'stay' => $request->only(['check_in_date', 'check_out_date', 'guests']),
        ]);
    }
}
