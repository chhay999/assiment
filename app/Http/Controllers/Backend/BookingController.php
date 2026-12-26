<?php

namespace App\Http\Controllers\Backend;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Mail\BookingApproved;
use App\Mail\BookingDeclined;
use App\Models\Booking;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * All bookings, for admins.
     */
    public function index(Request $request): View
    {
        $status = BookingStatus::tryFrom($request->string('status')->toString());

        return view('backend.bookings.index', [
            'heading' => 'All Bookings',
            'bookings' => $this->paginated(
                Booking::query()->when($status, fn (Builder $query) => $query->where('status', $status))
            ),
            'selectedStatus' => $status,
            'statusCounts' => Booking::query()->toBase()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }

    /**
     * Requests waiting for the property owner's decision.
     */
    public function requests(Request $request): View
    {
        return view('backend.bookings.index', [
            'heading' => 'Booking Requests',
            'bookings' => $this->paginated(
                Booking::query()->forPropertyOwner($request->user())->where('status', BookingStatus::Pending)
            ),
        ]);
    }

    /**
     * Bookings of the property owner that are no longer pending.
     */
    public function history(Request $request): View
    {
        return view('backend.bookings.index', [
            'heading' => 'Booking History',
            'bookings' => $this->paginated(
                Booking::query()->forPropertyOwner($request->user())->whereNot('status', BookingStatus::Pending)
            ),
        ]);
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);

        return view('backend.bookings.show', [
            'booking' => $booking->load(['user', 'room.roomType', 'room.property.owner']),
        ]);
    }

    public function approve(Booking $booking): RedirectResponse
    {
        $this->authorize('decide', $booking);

        if (! $booking->changeStatus(BookingStatus::Approved)) {
            return $this->alreadyDecided($booking);
        }

        rescue(fn () => Mail::to($booking->user)->send(new BookingApproved($booking)));

        return to_route('backend.bookings.show', $booking)
            ->with('status', 'Booking approved. The customer has been notified.');
    }

    public function decline(Booking $booking): RedirectResponse
    {
        $this->authorize('decide', $booking);

        if (! $booking->changeStatus(BookingStatus::Declined)) {
            return $this->alreadyDecided($booking);
        }

        rescue(fn () => Mail::to($booking->user)->send(new BookingDeclined($booking)));

        return to_route('backend.bookings.show', $booking)
            ->with('status', 'Booking declined. The customer has been notified.');
    }

    /**
     * @param  Builder<Booking>  $query
     */
    private function paginated(Builder $query): LengthAwarePaginator
    {
        return $query->with(['user', 'room.roomType', 'room.property'])
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->withQueryString();
    }

    private function alreadyDecided(Booking $booking): RedirectResponse
    {
        return to_route('backend.bookings.show', $booking)->withErrors([
            'booking' => 'This booking is no longer pending, so its status was not changed.',
        ]);
    }
}
