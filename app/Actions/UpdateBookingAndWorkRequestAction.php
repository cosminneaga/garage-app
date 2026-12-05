<?php

namespace App\Actions;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class UpdateBookingAndWorkRequestAction
{
    public function __construct(#[CurrentUser] protected User $user)
    {
        //
    }

    public function handle(Booking $booking, array $attributes): void
    {
        DB::transaction(function () use ($booking, $attributes) {
            $booking->confirmed_at = Arr::get($attributes, 'confirmed_at');
            $booking->checked_in_at = Arr::get($attributes, 'checked_in_at');
            $booking->cancelled_at = Arr::get($attributes, 'cancelled_at') ? Carbon::now()->format('d-m-Y H:i') : null;
            $booking->notes = Arr::get($attributes, 'notes');
            $booking->save();

            $booking->bookable->update([
                'service_type' => Arr::get($attributes, 'service_type'),
                'priority' => Arr::get($attributes, 'priority'),
            ]);
        });
    }
}
