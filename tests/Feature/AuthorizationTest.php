<?php

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('allows each area only for its roles', function (string $routeName, array $allowedRoles) {
    $this->get(route($routeName))->assertRedirect(route('login'));

    foreach (UserRole::cases() as $role) {
        $response = $this->actingAs(User::factory()->create(['role' => $role]))->get(route($routeName));

        expect($response->status())->toBe(in_array($role, $allowedRoles, true) ? 200 : 403, $role->label());
    }
})->with([
    ['backend.bookings.index', [UserRole::Admin]],
    ['users.index', [UserRole::Admin]],
    ['room-types.index', [UserRole::Admin]],
    ['services.index', [UserRole::Admin]],
    ['backend.bookings.requests', [UserRole::PropertyOwner]],
    ['backend.bookings.history', [UserRole::PropertyOwner]],
    ['properties.index', [UserRole::Admin, UserRole::PropertyOwner]],
    ['rooms.index', [UserRole::Admin, UserRole::PropertyOwner]],
    ['bookings.index', [UserRole::User]],
]);

it('keeps property owners out of properties and rooms they do not own', function () {
    $owner = User::factory()->propertyOwner()->create();
    $otherRoom = Room::factory()->for(Property::factory()->state(['name' => 'Rival Hotel']))->create(['title' => 'Rival Room']);
    $ownRoom = Room::factory()->for(Property::factory()->for($owner, 'owner'))->create(['title' => 'My Room']);

    $this->actingAs($owner);
    $this->get(route('rooms.index'))->assertSee('My Room')->assertDontSee('Rival Room');
    $this->get(route('properties.index'))->assertDontSee('Rival Hotel');
    $this->get(route('rooms.show', $otherRoom))->assertForbidden();
    $this->put(route('rooms.update', $otherRoom), [])->assertForbidden();
    $this->delete(route('rooms.destroy', $otherRoom))->assertForbidden();
    $this->put(route('properties.update', $otherRoom->property), [])->assertForbidden();
    $this->delete(route('properties.destroy', $otherRoom->property))->assertForbidden();

    $this->put(route('rooms.update', $ownRoom), [
        'property_id' => $otherRoom->property_id,
        'room_type_id' => $ownRoom->room_type_id,
        'title' => 'Moved',
        'floor' => 'First Floor',
        'capacity' => 2,
    ])->assertSessionHasErrors('property_id');
    expect($ownRoom->refresh()->title)->toBe('My Room');
});

it('makes property owners the owner of the properties they create', function () {
    $owner = User::factory()->propertyOwner()->create();
    $otherOwner = User::factory()->propertyOwner()->create();

    $this->actingAs($owner)->post(route('properties.store'), [
        'name' => 'Riverside', 'address' => 'Phnom Penh', 'owner_id' => $otherOwner->id,
    ])->assertRedirect(route('properties.index'));

    $property = Property::query()->firstOrFail();
    expect($property->owner_id)->toBe($owner->id);

    $this->post(route('rooms.store'), [
        'property_id' => $property->id,
        'room_type_id' => RoomType::factory()->create()->id,
        'title' => 'Room 1',
        'floor' => 'First Floor',
        'capacity' => 4,
    ])->assertRedirect(route('rooms.index'));
    $this->assertDatabaseHas('rooms', ['property_id' => $property->id, 'capacity' => 4]);
});

it('lets admins assign a property only to a property owner', function () {
    $admin = User::factory()->admin()->create();
    $owner = User::factory()->propertyOwner()->create();
    $data = ['name' => 'Riverside', 'address' => 'Phnom Penh'];

    $this->actingAs($admin)
        ->post(route('properties.store'), [...$data, 'owner_id' => User::factory()->create()->id])
        ->assertSessionHasErrors('owner_id');
    $this->post(route('properties.store'), [...$data, 'owner_id' => $owner->id])->assertSessionHasNoErrors();

    $property = Property::query()->sole();
    $this->get(route('properties.create'))->assertOk();
    $this->get(route('properties.edit', $property))->assertOk()->assertSee('Riverside');
    $this->delete(route('properties.destroy', $property))->assertSessionHasNoErrors();
    $this->assertSoftDeleted($property);
});

it('does not delete a property with rooms or a room with active bookings', function () {
    $booking = Booking::factory()->create();

    $this->actingAs(User::factory()->admin()->create());
    $this->delete(route('properties.destroy', $booking->room->property))->assertSessionHasErrors('property');
    $this->delete(route('rooms.destroy', $booking->room))->assertSessionHasErrors('room');

    $this->assertNotSoftDeleted($booking->room);
});

it('lets admins change roles but not their own or that of an owner with properties', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();
    $ownerWithProperty = Property::factory()->create()->owner;

    $this->actingAs($admin);
    $this->put(route('users.update', $user), ['role' => 'property_owner'])->assertSessionHasNoErrors();
    $this->put(route('users.update', $admin), ['role' => 'user'])->assertSessionHasErrors('role');
    $this->put(route('users.update', $ownerWithProperty), ['role' => 'user'])->assertSessionHasErrors('role');
    $this->put(route('users.update', $user), ['role' => 'superuser'])->assertSessionHasErrors('role');

    expect($user->refresh()->role)->toBe(UserRole::PropertyOwner)
        ->and($admin->refresh()->role)->toBe(UserRole::Admin)
        ->and($ownerWithProperty->refresh()->role)->toBe(UserRole::PropertyOwner);
});

it('forbids non-admins from changing roles', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->put(route('users.update', $user), ['role' => 'admin'])->assertForbidden();

    expect($user->refresh()->role)->toBe(UserRole::User);
});

it('sets a role from the command line', function () {
    $user = User::factory()->create();

    $this->artisan('user:role', ['email' => $user->email, 'role' => 'admin'])->assertSuccessful();
    $this->artisan('user:role', ['email' => $user->email, 'role' => 'king'])->assertFailed();
    $this->artisan('user:role', ['email' => 'nobody@example.com', 'role' => 'admin'])->assertFailed();

    expect($user->refresh()->role)->toBe(UserRole::Admin);
});
