<?php

use App\Enums\UserRole;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(LazilyRefreshDatabase::class);

function registrationData(array $overrides = []): array
{
    return [
        'name' => 'Sok Dara',
        'email' => 'dara@example.com',
        'phone' => '+855 12 345 678',
        'password' => 'secret-password',
        'password_confirmation' => 'secret-password',
        ...$overrides,
    ];
}

it('registers a user with a hashed password and signs them in', function () {
    $this->post(route('register'), registrationData())->assertRedirect(route('pages.room_index'));

    $user = User::query()->where('email', 'dara@example.com')->firstOrFail();
    expect($user->role)->toBe(UserRole::User)
        ->and($user->phone)->toBe('+855 12 345 678')
        ->and($user->password)->not->toBe('secret-password')
        ->and(Hash::check('secret-password', $user->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);
});

it('ignores a role submitted during registration', function () {
    $this->post(route('register'), registrationData(['role' => 'admin']));

    expect(User::query()->firstOrFail()->role)->toBe(UserRole::User);
});

it('rejects invalid registration data', function (array $overrides, string $field) {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->post(route('register'), registrationData($overrides))->assertSessionHasErrors($field);

    $this->assertGuest();
    $this->assertDatabaseCount('users', 1);
})->with([
    'missing name' => [['name' => ''], 'name'],
    'malformed email' => [['email' => 'not-an-email'], 'email'],
    'email in use' => [['email' => 'taken@example.com'], 'email'],
    'missing phone' => [['phone' => ''], 'phone'],
    'letters in phone' => [['phone' => 'call me maybe'], 'phone'],
    'short password' => [['password' => 'short', 'password_confirmation' => 'short'], 'password'],
    'unconfirmed password' => [['password_confirmation' => 'different-password'], 'password'],
]);

it('sends each role to its own page after login', function (UserRole $role, string $routeName) {
    $user = User::factory()->create(['role' => $role]);

    $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route($routeName));

    $this->assertAuthenticatedAs($user);
    $this->get(route($routeName))->assertOk();
    $this->get(route('login'))->assertRedirect(route($routeName));
})->with([
    'admin' => [UserRole::Admin, 'backend.bookings.index'],
    'property owner' => [UserRole::PropertyOwner, 'backend.bookings.requests'],
    'user' => [UserRole::User, 'pages.room_index'],
]);

it('returns a guest to the booking form after login', function () {
    $user = User::factory()->create();
    $bookingForm = route('bookings.create', Room::factory()->create());

    $this->get($bookingForm)->assertRedirect(route('login'));
    $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertRedirect($bookingForm);
});

it('rejects a wrong password', function () {
    $user = User::factory()->create();

    $this->post(route('login'), ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('logs the user out', function () {
    $this->actingAs(User::factory()->create())->post(route('logout'))->assertRedirect('/');

    $this->assertGuest();
});

it('renders the login and register pages', function () {
    $this->get(route('login'))->assertOk()->assertSee('Password');
    $this->get(route('register'))->assertOk()->assertSee('Phone Number');
});
