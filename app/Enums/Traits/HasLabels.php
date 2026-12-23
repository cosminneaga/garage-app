<?php

namespace App\Enums\Traits;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

trait HasLabels
{
    public static function labels(): Collection
    {
        return Collection::make(self::cases())
            ->map(fn ($case) => Str::headline($case->value));
    }
}
