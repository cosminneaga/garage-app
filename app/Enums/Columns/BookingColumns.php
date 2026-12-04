<?php

declare(strict_types=1);

namespace App\Enums\Columns;

use App\Traits\HasEnumOptions;

enum BookingColumns: string
{
    use HasEnumOptions;

    case ID = 'id';
    case CONFIRMED_AT = 'confirmed_at';
    case CHECKED_IN_AT = 'checked_in_at';

}
