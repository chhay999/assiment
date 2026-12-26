<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\CarbonInterface;
use Database\Factories\RoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['property_id', 'room_type_id', 'title', 'floor', 'capacity'])]
class Room extends Model
{
    /** @use HasFactory<RoomFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Includes deleted types and properties so past bookings stay readable.
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class)->withTrashed();
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class)->withTrashed();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Rooms customers can see: they need a property (someone to approve the
     * booking) and a room type (a price).
     */
    #[Scope]
    protected function bookable(Builder $query): void
    {
        $query->whereHas('property', fn (Builder $property) => $property->whereNull('deleted_at'))
            ->whereHas('roomType', fn (Builder $roomType) => $roomType->whereNull('deleted_at'));
    }

    #[Scope]
    protected function availableBetween(Builder $query, CarbonInterface $checkIn, CarbonInterface $checkOut): void
    {
        $query->whereDoesntHave('bookings', fn (Builder $booking) => $booking->reserving($checkIn, $checkOut));
    }

    public function isAvailableBetween(CarbonInterface $checkIn, CarbonInterface $checkOut): bool
    {
        return $this->bookings()->reserving($checkIn, $checkOut)->doesntExist();
    }

    public function hasActiveBookings(): bool
    {
        return $this->bookings()
            ->whereIn('status', BookingStatus::blocking())
            ->where('check_out_date', '>', today()->toDateString())
            ->exists();
    }

    public function totalPriceFor(CarbonInterface $checkIn, CarbonInterface $checkOut): float
    {
        return round($this->roomType->price * Booking::nightsBetween($checkIn, $checkOut), 2);
    }
}
