<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class RoomTypeController extends Controller
{
    public function index(): View
    {
        return view('backend.room_types.index', [
            'roomTypes' => RoomType::latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('backend.room_types.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'thumbnail' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'price' => ['required', 'numeric', 'min:0'],
            'name' => ['required', 'string', 'max:50'],
            'star' => ['required', 'integer', 'between:1,5'],
            'accessories' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string'],
        ]);

        $thumbnail = $request->file('thumbnail')->store('room-types', 'public');
        if ($thumbnail === false) {
            throw new RuntimeException('The room type image could not be stored.');
        }

        $data['thumbnail'] = $thumbnail;
        $data['accessories'] = $this->parseAccessories($data['accessories'] ?? '');
        RoomType::create($data);

        return to_route('room-types.index')->with('status', 'Room type created.');
    }

    public function show(RoomType $roomType): View
    {
        return view('backend.room_types.show', compact('roomType'));
    }

    public function edit(RoomType $roomType): View
    {
        $accessories = collect($roomType->accessories)
            ->map(fn (mixed $value, int|string $key): string => $key.':'.($value ?? ''))
            ->implode(', ');

        return view('backend.room_types.edit', compact('roomType', 'accessories'));
    }

    public function update(Request $request, RoomType $roomType): RedirectResponse
    {
        $data = $request->validate([
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'price' => ['required', 'numeric', 'min:0'],
            'name' => ['required', 'string', 'max:50'],
            'star' => ['required', 'integer', 'between:1,5'],
            'accessories' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string'],
        ]);

        $oldThumbnail = $roomType->thumbnail;
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail')->store('room-types', 'public');
            if ($thumbnail === false) {
                throw new RuntimeException('The room type image could not be stored.');
            }

            $data['thumbnail'] = $thumbnail;
        } else {
            unset($data['thumbnail']);
        }

        $data['accessories'] = $this->parseAccessories($data['accessories'] ?? '');
        $roomType->update($data);

        if (isset($data['thumbnail'])) {
            $this->deleteStoredThumbnail($oldThumbnail);
        }

        return to_route('room-types.index')->with('status', 'Room type updated.');
    }

    public function destroy(RoomType $roomType): RedirectResponse
    {
        if ($roomType->rooms()->exists()) {
            return back()->withErrors([
                'roomType' => 'This room type cannot be deleted while rooms use it.',
            ]);
        }

        $roomType->delete();

        return to_route('room-types.index')->with('status', 'Room type deleted.');
    }

    /**
     * @return array<string|int, string|null>
     */
    private function parseAccessories(string $accessories): array
    {
        $parsed = [];

        foreach (explode(',', $accessories) as $pair) {
            [$key, $value] = array_pad(explode(':', $pair, 2), 2, null);
            $key = trim($key);

            if ($key !== '') {
                $parsed[$key] = $value !== null && trim($value) !== '' ? trim($value) : null;
            }
        }

        return $parsed;
    }

    private function deleteStoredThumbnail(string $thumbnail): void
    {
        if (preg_match('/\Aroom-types\/[A-Za-z0-9._-]+\z/', $thumbnail) !== 1) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($thumbnail) && ! $disk->delete($thumbnail)) {
            throw new RuntimeException('The room type image could not be deleted.');
        }
    }
}
