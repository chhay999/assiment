<?php

namespace App\Policies;

use App\Models\Room;
use App\Models\User;

class RoomPolicy
{
    /**
     * Rooms without a property can only be managed by an admin.
     */
    public function manage(User $user, Room $room): bool
    {
        return $user->isAdmin()
            || ($user->isPropertyOwner() && $room->property?->owner_id === $user->id);
    }
}
