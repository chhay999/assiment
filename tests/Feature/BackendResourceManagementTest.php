<?php

use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(LazilyRefreshDatabase::class);

it('requires authentication for all backend resource pages', function () {
    $this->get(route('rooms.index'))->assertRedirect(route('login'));
    $this->get(route('room-types.index'))->assertRedirect(route('login'));
    $this->get(route('services.index'))->assertRedirect(route('login'));
});

it('creates, updates, and soft deletes rooms', function () {
    $user = User::factory()->admin()->create();
    $property = Property::factory()->create();
    $roomType = RoomType::create([
        'thumbnail' => 'room-types/suite.jpg',
        'price' => 150,
        'name' => 'Suite',
        'star' => 4,
        'accessories' => [],
    ]);

    $this->actingAs($user)
        ->get(route('rooms.create'))
        ->assertOk()
        ->assertSee('Suite');

    $this->actingAs($user)
        ->post(route('rooms.store'), [
            'property_id' => $property->id,
            'capacity' => 2,
            'room_type_id' => $roomType->id,
            'title' => 'Room 101',
            'floor' => 'First Floor',
        ])
        ->assertRedirect(route('rooms.index'));

    $room = Room::query()->firstOrFail();
    $this->assertDatabaseHas('rooms', ['id' => $room->id, 'title' => 'Room 101']);

    $this->actingAs($user)
        ->get(route('rooms.index'))
        ->assertOk()
        ->assertSee('Room 101');

    $this->actingAs($user)
        ->get(route('rooms.show', $room))
        ->assertOk()
        ->assertSee('First Floor');

    $this->actingAs($user)
        ->get(route('rooms.edit', $room))
        ->assertOk()
        ->assertSee('Room 101');

    $this->actingAs($user)
        ->put(route('rooms.update', $room), [
            'property_id' => $property->id,
            'capacity' => 2,
            'room_type_id' => $roomType->id,
            'title' => 'Room 102',
            'floor' => 'Second Floor',
        ])
        ->assertRedirect(route('rooms.index'));

    $this->assertDatabaseHas('rooms', [
        'id' => $room->id,
        'title' => 'Room 102',
        'floor' => 'Second Floor',
    ]);

    $this->actingAs($user)
        ->delete(route('rooms.destroy', $room))
        ->assertRedirect(route('rooms.index'));

    $this->assertSoftDeleted('rooms', ['id' => $room->id]);
});

it('rejects a room that references an unavailable room type', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('rooms.store'), [
            'property_id' => Property::factory()->create()->id,
            'capacity' => 2,
            'room_type_id' => 999,
            'title' => 'Room 101',
            'floor' => 'First Floor',
        ])
        ->assertSessionHasErrors('room_type_id');

    $this->assertDatabaseCount('rooms', 0);
});

it('creates, updates, and soft deletes room types while preserving their images', function () {
    Storage::fake('public');
    $user = User::factory()->admin()->create();

    $this->actingAs($user)
        ->get(route('room-types.create'))
        ->assertOk()
        ->assertSee('Create Room Type');

    $this->actingAs($user)
        ->post(route('room-types.store'), [
            'thumbnail' => UploadedFile::fake()->image('suite.jpg'),
            'price' => '150.50',
            'name' => 'Suite',
            'star' => 4,
            'accessories' => 'Beds:2, Wifi:Yes',
            'description' => 'A comfortable suite.',
        ])
        ->assertRedirect(route('room-types.index'));

    $roomType = RoomType::query()->firstOrFail();
    $oldThumbnail = $roomType->thumbnail;
    expect($roomType->accessories)->toBe(['Beds' => '2', 'Wifi' => 'Yes']);
    Storage::disk('public')->assertExists($oldThumbnail);

    $this->actingAs($user)
        ->get(route('room-types.index'))
        ->assertOk()
        ->assertSee('Suite');

    $this->actingAs($user)
        ->get(route('room-types.show', $roomType))
        ->assertOk()
        ->assertSee('Beds: 2');

    $this->actingAs($user)
        ->get(route('room-types.edit', $roomType))
        ->assertOk()
        ->assertSee('Suite');

    $this->actingAs($user)
        ->put(route('room-types.update', $roomType), [
            'thumbnail' => UploadedFile::fake()->image('updated-suite.jpg'),
            'price' => '175',
            'name' => 'Deluxe Suite',
            'star' => 5,
            'accessories' => 'Beds:3',
            'description' => 'An upgraded suite.',
        ])
        ->assertRedirect(route('room-types.index'));

    $roomType->refresh();
    expect($roomType->name)->toBe('Deluxe Suite');
    expect($roomType->accessories)->toBe(['Beds' => '3']);
    Storage::disk('public')->assertMissing($oldThumbnail);
    Storage::disk('public')->assertExists($roomType->thumbnail);

    $this->actingAs($user)
        ->delete(route('room-types.destroy', $roomType))
        ->assertRedirect(route('room-types.index'));

    $this->assertSoftDeleted('room_types', ['id' => $roomType->id]);
    Storage::disk('public')->assertExists($roomType->thumbnail);
});

it('prevents deleting a room type while rooms still use it', function () {
    Storage::fake('public');
    $user = User::factory()->admin()->create();
    $roomType = RoomType::create([
        'thumbnail' => 'room-types/suite.jpg',
        'price' => 150,
        'name' => 'Suite',
        'star' => 4,
        'accessories' => [],
    ]);
    $room = Room::create([
        'room_type_id' => $roomType->id,
        'title' => 'Room 101',
        'floor' => 'First Floor',
    ]);

    $this->actingAs($user)
        ->delete(route('room-types.destroy', $roomType))
        ->assertRedirect()
        ->assertSessionHasErrors('roomType');

    $this->assertDatabaseHas('room_types', [
        'id' => $roomType->id,
        'deleted_at' => null,
    ]);
    $this->assertModelExists($room);
});

it('validates room type images and retains the current image when an update has no replacement', function () {
    Storage::fake('public');
    $user = User::factory()->admin()->create();

    $this->actingAs($user)
        ->post(route('room-types.store'), [
            'thumbnail' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            'price' => '150',
            'name' => 'Suite',
            'star' => 4,
        ])
        ->assertSessionHasErrors('thumbnail');

    $this->assertDatabaseCount('room_types', 0);

    $this->actingAs($user)
        ->post(route('room-types.store'), [
            'thumbnail' => UploadedFile::fake()->image('oversize.jpg')->size(2049),
            'price' => '150',
            'name' => 'Suite',
            'star' => 4,
        ])
        ->assertSessionHasErrors('thumbnail');

    $this->assertDatabaseCount('room_types', 0);

    $roomType = RoomType::create([
        'thumbnail' => 'room-types/existing.jpg',
        'price' => 150,
        'name' => 'Suite',
        'star' => 4,
        'accessories' => [],
    ]);

    $this->actingAs($user)
        ->put(route('room-types.update', $roomType), [
            'price' => '155',
            'name' => 'Suite',
            'star' => 4,
            'accessories' => '',
            'description' => '',
        ])
        ->assertRedirect(route('room-types.index'));

    expect($roomType->refresh()->thumbnail)->toBe('room-types/existing.jpg');
});

it('creates, edits, and deletes services', function () {
    $user = User::factory()->admin()->create();

    $this->actingAs($user)
        ->get(route('services.create'))
        ->assertOk()
        ->assertSee('Create Service');

    $this->actingAs($user)
        ->post(route('services.store'), [
            'icon' => 'fa fa-wifi',
            'title' => 'Free Wi-Fi',
            'description' => 'Internet access throughout the hotel.',
        ])
        ->assertRedirect(route('services.index'));

    $service = Service::query()->firstOrFail();

    $this->actingAs($user)
        ->get(route('services.index'))
        ->assertOk()
        ->assertSee('Free Wi-Fi');

    $this->actingAs($user)
        ->get(route('services.show', $service))
        ->assertOk()
        ->assertSee('Free Wi-Fi');

    $this->actingAs($user)
        ->get(route('services.edit', $service))
        ->assertOk()
        ->assertSee('Free Wi-Fi');

    $this->actingAs($user)
        ->put(route('services.update', $service), [
            'icon' => 'fa fa-coffee',
            'title' => 'Breakfast',
            'description' => 'Breakfast is included.',
        ])
        ->assertRedirect(route('services.index'));

    $this->assertDatabaseHas('services', [
        'id' => $service->id,
        'title' => 'Breakfast',
        'icon' => 'fa fa-coffee',
    ]);

    $this->actingAs($user)
        ->delete(route('services.destroy', $service))
        ->assertRedirect(route('services.index'));

    $this->assertDatabaseMissing('services', ['id' => $service->id]);
});

it('validates service fields before storing', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('services.store'), [])
        ->assertSessionHasErrors(['icon', 'title']);

    $this->assertDatabaseCount('services', 0);
});
