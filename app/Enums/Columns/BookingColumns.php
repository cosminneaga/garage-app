<?php

declare(strict_types=1);

namespace App\Enums\Columns;

use App\Traits\HasEnumOptions;

enum BookingColumns: string
{
    use HasEnumOptions;

    case ID = 'id';
    case NUMBER = 'number';
    case CONFIRMED_AT = 'confirmed_at';
    case CHECKED_IN_AT = 'checked_in_at';
    case IN_PROGRESS_AT = 'in_progress_at';
    case COMPLETED_AT = 'completed_at';
    case CANCELLED_AT = 'cancelled_at';
    case IN_REVIEW_AT = 'in_review_at';

}
