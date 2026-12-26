<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Declined = 'declined';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return $this->name;
    }

    /**
     * Bootstrap classes used for the status badge.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'bg-warning text-dark',
            self::Approved => 'bg-success',
            self::Declined => 'bg-danger',
            self::Cancelled => 'bg-secondary',
        };
    }

    /**
     * Statuses that reserve the room for the booked dates.
     *
     * @return list<self>
     */
    public static function blocking(): array
    {
        return [self::Pending, self::Approved];
    }

    public function canChangeTo(self $status): bool
    {
        return in_array($status, match ($this) {
            self::Pending => [self::Approved, self::Declined, self::Cancelled],
            self::Approved => [self::Cancelled],
            self::Declined, self::Cancelled => [],
        }, true);
    }
}
