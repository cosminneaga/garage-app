<?php

namespace App\Actions;

use App\Enums\WorkRequestSource;
use App\Models\Booking;
use App\Models\User;
use App\Models\WorkRequest;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class StoreBookingAndWorkRequestAction
{
    public function __construct(#[CurrentUser] protected User $user)
    {
        //
    }

    public function handle(array $attributes): Booking
    {
        return DB::transaction(function () use ($attributes) {
            # create booking
            $booking = Booking::create([
                'company_id' => Arr::get($attributes, 'company_id'),
                'client_id' => Arr::get($attributes, 'client_id'),
                'confirmed_at' => Arr::get($attributes, 'confirmed_at'),
                'notes' => Arr::get($attributes, 'notes'),
            ]);

            # create work request
            $booking = Booking::find($booking->id);
            $wr = WorkRequest::create([
                'source' => WorkRequestSource::BOOKING,
                'service_type' => Arr::get($attributes, 'service_type'),
                'priority' => Arr::get($attributes, 'priority'),
                'company_id' => Arr::get($attributes, 'company_id'),
                'client_id' => Arr::get($attributes, 'client_id'),
                'vehicle_id' => Arr::get($attributes, 'vehicle_id'),
                'booking_id' => $booking->id,
            ]);
            $booking->bookable()->associate($wr);
            $booking->save();

            return $booking;
        });
    }
}
