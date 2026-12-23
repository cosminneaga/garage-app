<?php

namespace App\Enums\Traits;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

trait HasSelectOptions
{
    public static function options(): Collection
    {
        return Collection::make(self::cases())
            ->map(fn ($case) => (object) [
                'label' => Str::headline($case->value),
                'value' => $case->value,
            ]);
    }
}
