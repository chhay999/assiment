<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin()
            || $this->cancel($user, $booking)
            || $this->decide($user, $booking);
    }

    /**
     * Approving and declining is up to the owner of the booked property.
     */
    public function decide(User $user, Booking $booking): bool
    {
        return $user->isPropertyOwner() && $booking->room->property?->owner_id === $user->id;
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $user->isCustomer() && $booking->user_id === $user->id;
    }
}
