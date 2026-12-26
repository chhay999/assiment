<?php

use App\Enums\BookingStatus;
use App\Mail\BookingRequested;
use App\Mail\NewBookingReceived;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    $this->travelTo('2027-03-01 09:00:00');
    Mail::fake();
});

function stay(string $checkIn, string $checkOut, int $guests = 1): array
{
    return ['check_in_date' => $checkIn, 'check_out_date' => $checkOut, 'guests' => $guests];
}

it('saves a pending booking priced by the server and emails both parties', function () {
    $user = User::factory()->create();
    $room = Room::factory()->for(RoomType::factory()->state(['price' => 45.55]))->create();

    $this->actingAs($user)->post(route('bookings.store', $room), [
        ...stay('2027-03-10', '2027-03-13', 2),
        'total_price' => 1,
        'status' => 'approved',
        'user_id' => User::factory()->create()->id,
    ])->assertRedirect(route('bookings.show', Booking::query()->sole()));

    $booking = Booking::query()->sole();
    expect($booking->user_id)->toBe($user->id)
        ->and($booking->room_id)->toBe($room->id)
        ->and($booking->check_in_date->toDateString())->toBe('2027-03-10')
        ->and($booking->check_out_date->toDateString())->toBe('2027-03-13')
        ->and($booking->guests)->toBe(2)
        ->and($booking->total_price)->toBe('136.65')
        ->and($booking->status)->toBe(BookingStatus::Pending);

    Mail::assertSentCount(2);
    Mail::assertSent(BookingRequested::class, fn (BookingRequested $mail) => $mail->hasTo($user->email));
    Mail::assertSent(NewBookingReceived::class, fn (NewBookingReceived $mail) => $mail->hasTo($room->property->owner->email));
});

it('rejects invalid stays', function (array $data, string $field) {
    $room = Room::factory()->create(['capacity' => 2]);

    $this->actingAs(User::factory()->create())
        ->post(route('bookings.store', $room), $data)
        ->assertSessionHasErrors($field);

    $this->assertDatabaseCount('bookings', 0);
    Mail::assertNothingSent();
})->with([
    'nothing submitted' => [[], 'check_in_date'],
    'check-in in the past' => [stay('2027-02-28', '2027-03-02'), 'check_in_date'],
    'check-out before check-in' => [stay('2027-03-10', '2027-03-09'), 'check_out_date'],
    'check-out on check-in day' => [stay('2027-03-10', '2027-03-10'), 'check_out_date'],
    'malformed date' => [stay('10/03/2027', '2027-03-12'), 'check_in_date'],
    'over 30 nights' => [stay('2027-03-10', '2027-04-10'), 'check_out_date'],
    'more guests than the room sleeps' => [stay('2027-03-10', '2027-03-12', 3), 'guests'],
    'no guests' => [stay('2027-03-10', '2027-03-12', 0), 'guests'],
]);

it('refuses a stay that overlaps an existing booking', function (string $checkIn, string $checkOut) {
    $existing = Booking::factory()->staying('2027-03-10', '2027-03-15')->create();

    $this->actingAs(User::factory()->create())
        ->post(route('bookings.store', $existing->room), stay($checkIn, $checkOut))
        ->assertSessionHasErrors('check_in_date');

    $this->assertDatabaseCount('bookings', 1);
    Mail::assertNothingSent();
})->with([
    'same dates' => ['2027-03-10', '2027-03-15'],
    'overlapping the start' => ['2027-03-08', '2027-03-11'],
    'overlapping the end' => ['2027-03-14', '2027-03-18'],
    'inside' => ['2027-03-12', '2027-03-13'],
    'around' => ['2027-03-08', '2027-03-18'],
]);

it('accepts stays that touch an existing booking without sharing a night', function (string $checkIn, string $checkOut) {
    $existing = Booking::factory()->approved()->staying('2027-03-10', '2027-03-15')->create();

    $this->actingAs(User::factory()->create())
        ->post(route('bookings.store', $existing->room), stay($checkIn, $checkOut))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseCount('bookings', 2);
})->with([
    'leaving on arrival day' => ['2027-03-08', '2027-03-10'],
    'arriving on departure day' => ['2027-03-15', '2027-03-16'],
]);

it('blocks dates only for pending and approved bookings', function (BookingStatus $status, bool $available) {
    $existing = Booking::factory()->staying('2027-03-10', '2027-03-15')->create(['status' => $status]);

    $this->actingAs(User::factory()->create())
        ->getJson(route('bookings.availability', [$existing->room, ...stay('2027-03-10', '2027-03-12')]))
        ->assertOk()
        ->assertJson(['available' => $available, 'nights' => 2]);
})->with([
    [BookingStatus::Pending, false],
    [BookingStatus::Approved, false],
    [BookingStatus::Declined, true],
    [BookingStatus::Cancelled, true],
]);

it('reports validation errors from the availability check', function () {
    $this->actingAs(User::factory()->create())
        ->getJson(route('bookings.availability', [Room::factory()->create(), ...stay('2027-03-10', '2027-03-12', 9)]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['guests' => 'This room sleeps at most 2 guest(s).']);
});

it('keeps the booking when an email cannot be sent', function () {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP is down'));

    $this->actingAs(User::factory()->create())
        ->post(route('bookings.store', Room::factory()->create()), stay('2027-03-10', '2027-03-12'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status');

    $this->assertDatabaseCount('bookings', 1);
});

it('allows only customers to book', function () {
    $room = Room::factory()->create();

    $this->post(route('bookings.store', $room), stay('2027-03-10', '2027-03-12'))->assertRedirect(route('login'));
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('bookings.store', $room), stay('2027-03-10', '2027-03-12'))->assertForbidden();
    $this->actingAs($room->property->owner)
        ->post(route('bookings.store', $room), stay('2027-03-10', '2027-03-12'))->assertForbidden();

    $this->assertDatabaseCount('bookings', 0);
});

it('lists rooms that fit the search', function () {
    $hotel = Property::factory()->create(['name' => 'Riverside']);
    Room::factory()->for($hotel)->create(['title' => 'Family Room', 'capacity' => 4]);
    $busy = Room::factory()->for($hotel)->create(['title' => 'Busy Room', 'capacity' => 4]);
    Booking::factory()->for($busy)->staying('2027-03-10', '2027-03-15')->create();
    Room::factory()->create(['title' => 'Tiny Room', 'capacity' => 1]);

    $this->get(route('pages.room_index'))->assertSeeInOrder(['Busy Room', 'Family Room', 'Tiny Room']);
    $this->get(route('pages.room_index', stay('2027-03-12', '2027-03-13', 3)))
        ->assertSee('Family Room')->assertDontSee('Busy Room')->assertDontSee('Tiny Room');
    $this->get(route('pages.room_index', ['property_id' => $hotel->id]))
        ->assertSee('Family Room')->assertDontSee('Tiny Room');
    $this->get(route('pages.room_index', ['check_in_date' => '2027-03-12']))
        ->assertRedirect(route('pages.room_index'))->assertSessionHasErrors('check_out_date');
});

it('hides rooms that have no property or were deleted', function () {
    $withoutProperty = Room::factory()->create(['property_id' => null, 'title' => 'Orphan Room']);
    $deleted = Room::factory()->create();
    $deleted->delete();

    $this->get(route('pages.room_index'))->assertOk()->assertDontSee('Orphan Room');
    $this->get(route('pages.room_show', $withoutProperty))->assertNotFound();
    $this->get(route('pages.room_show', $deleted))->assertNotFound();
    $this->actingAs(User::factory()->create())->get(route('bookings.create', $withoutProperty))->assertNotFound();
});

it('renders the room and booking pages', function () {
    $room = Room::factory()->create(['title' => 'Garden Room']);

    $this->get(route('pages.room_show', $room))->assertOk()->assertSee('Garden Room')->assertSee('Book Now');
    $this->actingAs(User::factory()->create())
        ->get(route('bookings.create', [$room, ...stay('2027-03-10', '2027-03-12')]))
        ->assertOk()->assertSee('value="2027-03-10"', false);
    $this->actingAs($room->property->owner)
        ->get(route('pages.room_show', $room))->assertOk()->assertDontSee('Book Now');
});
