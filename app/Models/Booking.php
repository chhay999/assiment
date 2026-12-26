<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\CarbonInterface;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

/**
 * The status is deliberately not fillable: it only changes through changeStatus().
 */
#[Fillable(['user_id', 'room_id', 'check_in_date', 'check_out_date', 'guests', 'total_price'])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    public const int MAX_NIGHTS = 30;

    /**
     * @var array<string, string>
     */
    protected $attributes = [
        'status' => BookingStatus::Pending->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'check_in_date' => 'date:Y-m-d',
            'check_out_date' => 'date:Y-m-d',
            'total_price' => 'decimal:2',
            'status' => BookingStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Includes deleted rooms so booking history stays readable.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    /**
     * Bookings that hold a room for any night of the given stay. The check-out
     * day is free, so one guest can arrive the day another leaves.
     */
    #[Scope]
    protected function reserving(Builder $query, CarbonInterface $checkIn, CarbonInterface $checkOut): void
    {
        $query->whereIn('status', BookingStatus::blocking())
            ->where('check_in_date', '<', $checkOut->toDateString())
            ->where('check_out_date', '>', $checkIn->toDateString());
    }

    #[Scope]
    protected function forPropertyOwner(Builder $query, User $owner): void
    {
        $query->whereHas('room.property', fn (Builder $property) => $property->whereBelongsTo($owner, 'owner'));
    }

    public static function nightsBetween(CarbonInterface $checkIn, CarbonInterface $checkOut): int
    {
        return (int) $checkIn->diffInDays($checkOut);
    }

    public function nights(): int
    {
        return self::nightsBetween($this->check_in_date, $this->check_out_date);
    }

    /**
     * Customers can cancel a pending or approved booking until the day before check-in.
     */
    public function isCancellable(): bool
    {
        return $this->status->canChangeTo(BookingStatus::Cancelled) && $this->check_in_date->isAfter(today());
    }

    /**
     * Change the status if the current one allows it. The row is locked so two
     * simultaneous decisions cannot both succeed.
     */
    public function changeStatus(BookingStatus $status): bool
    {
        return DB::transaction(function () use ($status): bool {
            $current = self::query()->lockForUpdate()->findOrFail($this->id);

            if (! $current->status->canChangeTo($status)) {
                return false;
            }

            $current->status = $status;
            $current->save();
            $this->refresh();

            return true;
        });
    }
}
