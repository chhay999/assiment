<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        return view('backend.rooms.index', [
            'rooms' => Room::query()
                ->with(['roomType', 'property'])
                ->unless($request->user()->isAdmin(), fn (Builder $query) => $query->whereHas(
                    'property',
                    fn (Builder $property) => $property->whereBelongsTo($request->user(), 'owner'),
                ))
                ->latest()
                ->latest('id')
                ->paginate(15),
        ]);
    }

    public function create(Request $request): View
    {
        return view('backend.rooms.create', $this->formOptions($request->user()));
    }

    public function store(Request $request): RedirectResponse
    {
        Room::create($this->validated($request));

        return to_route('rooms.index')->with('status', 'Room created.');
    }

    public function show(Room $room): View
    {
        $this->authorize('manage', $room);

        return view('backend.rooms.show', [
            'room' => $room->load(['roomType', 'property']),
        ]);
    }

    public function edit(Request $request, Room $room): View
    {
        $this->authorize('manage', $room);

        return view('backend.rooms.edit', ['room' => $room, ...$this->formOptions($request->user())]);
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $this->authorize('manage', $room);

        $room->update($this->validated($request));

        return to_route('rooms.index')->with('status', 'Room updated.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $this->authorize('manage', $room);

        if ($room->hasActiveBookings()) {
            return back()->withErrors([
                'room' => 'This room cannot be deleted while it has pending or approved bookings.',
            ]);
        }

        $room->delete();

        return to_route('rooms.index')->with('status', 'Room deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'property_id' => [
                'required',
                'integer',
                Rule::in(Property::query()->manageableBy($request->user())->pluck('id')),
            ],
            'room_type_id' => [
                'required',
                'integer',
                Rule::exists('room_types', 'id')->whereNull('deleted_at'),
            ],
            'title' => ['required', 'string', 'max:255'],
            'floor' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'between:1,20'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(User $user): array
    {
        return [
            'properties' => Property::query()->manageableBy($user)->orderBy('name')->get(),
            'roomTypes' => RoomType::query()->orderBy('name')->get(),
        ];
    }
}
