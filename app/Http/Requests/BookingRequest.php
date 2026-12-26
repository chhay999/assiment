<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

/**
 * Validates a stay for the room in the route. Used both to check availability
 * and to submit the booking, so the two can never disagree.
 */
class BookingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'check_in_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date_format:Y-m-d', 'after:check_in_date'],
            'guests' => ['required', 'integer', 'min:1', 'max:'.$this->route('bookableRoom')->capacity],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'check_in_date.after_or_equal' => 'The check-in date cannot be in the past.',
            'check_out_date.after' => 'The check-out date must be after the check-in date.',
            'guests.max' => 'This room sleeps at most :max guest(s).',
        ];
    }

    /**
     * @return list<callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['check_in_date', 'check_out_date'])) {
                    return;
                }

                if (Booking::nightsBetween($this->checkIn(), $this->checkOut()) > Booking::MAX_NIGHTS) {
                    $validator->errors()->add('check_out_date', 'A stay can be at most '.Booking::MAX_NIGHTS.' nights.');
                }
            },
        ];
    }

    public function checkIn(): Carbon
    {
        return $this->date('check_in_date', 'Y-m-d')->startOfDay();
    }

    public function checkOut(): Carbon
    {
        return $this->date('check_out_date', 'Y-m-d')->startOfDay();
    }
}
