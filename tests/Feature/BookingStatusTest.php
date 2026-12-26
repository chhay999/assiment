<?php

use App\Enums\BookingStatus;
use App\Mail\BookingApproved;
use App\Mail\BookingCancelled;
use App\Mail\BookingDeclined;
use App\Mail\BookingRequested;
use App\Mail\NewBookingReceived;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(LazilyRefreshDatabase::class);

beforeEach(fn () => Mail::fake());

it('lets the property owner decide a pending booking and emails the customer', function (string $action, BookingStatus $status, string $mailable) {
    $booking = Booking::factory()->create();

    $this->actingAs($booking->room->property->owner)
        ->patch(route('backend.bookings.'.$action, $booking))
        ->assertRedirect(route('backend.bookings.show', $booking))
        ->assertSessionHas('status');

    expect($booking->refresh()->status)->toBe($status);
    Mail::assertSentCount(1);
    Mail::assertSent($mailable, fn ($mail) => $mail->hasTo($booking->user->email));
})->with([
    'approve' => ['approve', BookingStatus::Approved, BookingApproved::class],
    'decline' => ['decline', BookingStatus::Declined, BookingDeclined::class],
]);

it('does not change a booking that is no longer pending', function (BookingStatus $status, string $action) {
    $booking = Booking::factory()->create(['status' => $status]);

    $this->actingAs($booking->room->property->owner)
        ->patch(route('backend.bookings.'.$action, $booking))
        ->assertSessionHasErrors('booking');

    expect($booking->refresh()->status)->toBe($status);
    Mail::assertNothingSent();
})->with([BookingStatus::Approved, BookingStatus::Declined, BookingStatus::Cancelled])->with(['approve', 'decline']);

it('forbids everyone but the property owner from deciding a booking', function (string $action) {
    $booking = Booking::factory()->create();
    $others = [
        'another owner' => User::factory()->propertyOwner()->create(),
        'admin' => User::factory()->admin()->create(),
        'the customer' => $booking->user,
    ];

    foreach ($others as $user) {
        $this->actingAs($user)->patch(route('backend.bookings.'.$action, $booking))->assertForbidden();
    }

    expect($booking->refresh()->status)->toBe(BookingStatus::Pending);
})->with(['approve', 'decline']);

it('lets customers cancel an upcoming booking and emails the owner and every admin', function (BookingStatus $status) {
    $admins = User::factory()->admin()->count(2)->create();
    $booking = Booking::factory()->create(['status' => $status]);

    $this->actingAs($booking->user)
        ->patch(route('bookings.cancel', $booking))
        ->assertRedirect(route('bookings.show', $booking))
        ->assertSessionHas('status');

    expect($booking->refresh()->status)->toBe(BookingStatus::Cancelled);
    Mail::assertSentCount(3);
    foreach ([...$admins, $booking->room->property->owner] as $recipient) {
        Mail::assertSent(BookingCancelled::class, fn (BookingCancelled $mail) => $mail->hasTo($recipient->email));
    }
})->with([BookingStatus::Pending, BookingStatus::Approved]);

it('does not cancel bookings that are closed or have started', function (Closure $makeBooking) {
    $booking = $makeBooking();
    $status = $booking->status;

    $this->actingAs($booking->user)
        ->patch(route('bookings.cancel', $booking))
        ->assertSessionHasErrors('booking');

    expect($booking->refresh()->status)->toBe($status);
    Mail::assertNothingSent();
})->with([
    'declined' => [fn () => Booking::factory()->declined()->create()],
    'already cancelled' => [fn () => Booking::factory()->cancelled()->create()],
    'check-in today' => [fn () => Booking::factory()->approved()
        ->staying(today()->toDateString(), today()->addDay()->toDateString())->create()],
]);

it('forbids customers from viewing or cancelling the booking of someone else', function () {
    $booking = Booking::factory()->create();

    $this->actingAs(User::factory()->create());
    $this->get(route('bookings.show', $booking))->assertForbidden();
    $this->patch(route('bookings.cancel', $booking))->assertForbidden();

    expect($booking->refresh()->status)->toBe(BookingStatus::Pending);
});

it('shows customers only their own bookings', function () {
    $booking = Booking::factory()->create();
    $otherBooking = Booking::factory()->create();

    $this->actingAs($booking->user);
    $this->get(route('bookings.index'))->assertOk()
        ->assertSee($booking->room->title)->assertSee('Pending')->assertDontSee($otherBooking->room->title);
    $this->get(route('bookings.show', $booking))->assertOk()->assertSee('Cancel');
});

it('separates requests from history and hides bookings of other properties', function () {
    $pending = Booking::factory()->create();
    $owner = $pending->room->property->owner;
    $approved = Booking::factory()->approved()->for($pending->room)->create();
    $foreign = Booking::factory()->create();

    $this->actingAs($owner);
    $this->get(route('backend.bookings.requests'))->assertOk()
        ->assertSee(route('backend.bookings.show', $pending))
        ->assertSee(route('backend.bookings.approve', $pending))
        ->assertDontSee(route('backend.bookings.show', $approved))
        ->assertDontSee(route('backend.bookings.show', $foreign));
    $this->get(route('backend.bookings.history'))->assertOk()
        ->assertSee(route('backend.bookings.show', $approved))
        ->assertDontSee(route('backend.bookings.show', $pending));
    $this->get(route('backend.bookings.show', $pending))->assertOk()->assertSee($pending->user->phone);
    $this->get(route('backend.bookings.show', $foreign))->assertForbidden();
});

it('shows admins every booking and filters by status without decision buttons', function () {
    $pending = Booking::factory()->create();
    $declined = Booking::factory()->declined()->create();

    $this->actingAs(User::factory()->admin()->create());
    $this->get(route('backend.bookings.index'))->assertOk()
        ->assertSee(route('backend.bookings.show', $pending))
        ->assertSee(route('backend.bookings.show', $declined))
        ->assertDontSee('Approve</button>', false);
    $this->get(route('backend.bookings.index', ['status' => 'declined']))
        ->assertSee(route('backend.bookings.show', $declined))
        ->assertDontSee(route('backend.bookings.show', $pending));
    $this->get(route('backend.bookings.show', $pending))->assertOk()->assertSee($pending->user->email);
});

it('keeps booking history readable after the room is deleted', function () {
    $booking = Booking::factory()->declined()->create();
    $booking->room->delete();

    $this->actingAs($booking->user)->get(route('bookings.index'))->assertOk()->assertSee($booking->room->title);
});

it('renders the booking details in every email', function (string $mailable, string $text) {
    $booking = Booking::factory()->staying('2027-03-10', '2027-03-12')
        ->for(User::factory()->state(['name' => '[Click](https://evil.test)']))
        ->create(['total_price' => 1234.5]);

    $mail = new $mailable($booking);

    $mail->assertHasSubject($mail->envelope()->subject);
    $mail->assertSeeInHtml($text);
    $mail->assertSeeInHtml($booking->room->title);
    $mail->assertSeeInHtml('Wed, 10 Mar 2027');
    $mail->assertSeeInHtml('1234.50');
    $mail->assertDontSeeInHtml('href="https://evil.test"', false);
})->with([
    [BookingRequested::class, 'Booking request received'],
    [NewBookingReceived::class, 'New booking request'],
    [BookingApproved::class, 'Booking approved'],
    [BookingDeclined::class, 'Booking declined'],
    [BookingCancelled::class, 'Booking cancelled'],
]);
