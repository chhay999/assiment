<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case PropertyOwner = 'property_owner';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::PropertyOwner => 'Property Owner',
            self::User => 'User',
        };
    }

    /**
     * Name of the route each role lands on after authenticating.
     */
    public function homeRoute(): string
    {
        return match ($this) {
            self::Admin => 'backend.bookings.index',
            self::PropertyOwner => 'backend.bookings.requests',
            self::User => 'pages.room_index',
        };
    }
}
