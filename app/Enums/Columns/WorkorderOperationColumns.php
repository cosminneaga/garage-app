<?php

declare(strict_types=1);

namespace App\Enums\Columns;

use App\Traits\HasEnumOptions;

enum WorkorderOperationColumns: string
{
    use HasEnumOptions;

    case ID = 'id';
    case TYPE = 'type';
    case LABOUR_COST = 'labour_cost';
}
