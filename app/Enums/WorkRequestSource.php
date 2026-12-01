<?php

declare(strict_types=1);

namespace App\Enums;

use App\Traits\HasEnumOptions;

enum WorkRequestSource: string
{
    use HasEnumOptions;

    case BOOKING = 'booking';
    case WALK_IN = 'walk_in';
    case PHONE = 'phone';
    case EMAIL = 'email';
    case INTERNAL = 'internal';
    case WARRANTY = 'warranty';
    case OTHER = 'other';

    public function label(): string
    {
        return match($this) {
            self::BOOKING => 'Booking',
            self::WALK_IN => 'Walk in workshop',
            self::PHONE => 'Through phone',
            self::EMAIL => 'Email notification',
            self::INTERNAL => 'Internal job',
            self::WARRANTY => 'Warrranty coverage',
            self::OTHER => 'Other',
        };
    }
}
