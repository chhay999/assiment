<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class SearchRoomsRequest extends FormRequest
{
    /**
     * The search form is on several pages, so errors always go to the room list.
     *
     * @var string
     */
    protected $redirectRoute = 'pages.room_index';

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'check_in_date' => ['nullable', 'required_with:check_out_date', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out_date' => ['nullable', 'required_with:check_in_date', 'date_format:Y-m-d', 'after:check_in_date'],
            'guests' => ['nullable', 'integer', 'min:1', 'max:255'],
            'property_id' => ['nullable', 'integer'],
        ];
    }

    public function checkIn(): ?Carbon
    {
        return $this->filled('check_in_date') ? $this->date('check_in_date', 'Y-m-d')->startOfDay() : null;
    }

    public function checkOut(): ?Carbon
    {
        return $this->filled('check_out_date') ? $this->date('check_out_date', 'Y-m-d')->startOfDay() : null;
    }
}
