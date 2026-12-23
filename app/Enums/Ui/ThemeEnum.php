<?php

namespace App\Enums\Ui;

use App\Enums\Traits\HasSelectOptions;

enum ThemeEnum: string
{
    use HasSelectOptions;

    case LIGHT = 'light';
    case DARK = 'dark';
}
