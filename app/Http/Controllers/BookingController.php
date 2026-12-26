<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Http\Requests\BookingRequest;
use App\Mail\BookingCancelled;
use App\Mail\BookingRequested;
use App\Mail\NewBookingReceived;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        return view('bookings.index', [
            'bookings' => $request->user()->bookings()
                ->with(['room.roomType', 'room.property'])
                ->latest()
                ->latest('id')
                ->paginate(10),
        ]);
    }

    public function create(Request $request, Room $bookableRoom): View
    {
        return view('bookings.create', [
            'room' => $bookableRoom,
            'stay' => $request->only(['check_in_date', 'check_out_date', 'guests']),
        ]);
    }

    /**
     * Tell the booking form whether the stay is free and what it costs.
     */
    public function availability(BookingRequest $request, Room $bookableRoom): JsonResponse
    {
        return response()->json([
            'available' => $bookableRoom->isAvailableBetween($request->checkIn(), $request->checkOut()),
            'nights' => Booking::nightsBetween($request->checkIn(), $request->checkOut()),
            'total_price' => number_format($bookableRoom->totalPriceFor($request->checkIn(), $request->checkOut()), 2),
        ]);
    }

    public function store(BookingRequest $request, Room $bookableRoom): RedirectResponse
    {
        // Locking the room first makes simultaneous requests for it wait in line,
        // so the availability check below always sees the previous booking.
        $booking = DB::transaction(function () use ($request, $bookableRoom): ?Booking {
            $room = Room::query()->lockForUpdate()->findOrFail($bookableRoom->id);

            if (! $room->isAvailableBetween($request->checkIn(), $request->checkOut())) {
                return null;
            }

            return $request->user()->bookings()->create([
                'room_id' => $room->id,
                'check_in_date' => $request->checkIn()->toDateString(),
                'check_out_date' => $request->checkOut()->toDateString(),
                'guests' => $request->integer('guests'),
                'total_price' => $room->totalPriceFor($request->checkIn(), $request->checkOut()),
            ]);
        });

        if ($booking === null) {
            return back()->withInput()->withErrors([
                'check_in_date' => 'This room is already booked for some of these dates. Please choose other dates.',
            ]);
        }

        // A mail failure is logged but must not undo or hide a saved booking.
        rescue(fn () => Mail::to($booking->user)->send(new BookingRequested($booking)));
        rescue(fn () => Mail::to($booking->room->property->owner)->send(new NewBookingReceived($booking)));

        return to_route('bookings.show', $booking)
            ->with('status', 'Your booking request has been sent. We will email you when the property responds.');
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);

        return view('bookings.show', [
            'booking' => $booking->load(['room.roomType', 'room.property']),
        ]);
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        if (! $booking->isCancellable() || ! $booking->changeStatus(BookingStatus::Cancelled)) {
            return to_route('bookings.show', $booking)->withErrors([
                'booking' => 'This booking can no longer be cancelled.',
            ]);
        }

        User::query()
            ->where('role', UserRole::Admin)
            ->get()
            ->push($booking->room->property->owner)
            ->each(fn (User $recipient) => rescue(fn () => Mail::to($recipient)->send(new BookingCancelled($booking))));

        return to_route('bookings.show', $booking)->with('status', 'Your booking has been cancelled.');
    }
}
