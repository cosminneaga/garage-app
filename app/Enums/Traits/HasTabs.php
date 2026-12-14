<?php

namespace App\Enums\Traits;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

trait HasTabs
{
    public static function tabs(array $tabs): Collection
    {
        return Collection::make($tabs)
            ->map(fn (string $tab) => (object) [
                'label' => Str::title($tab),
                'slug' => $tab,
            ]);
    }

    public static function tab(string $tab, mixed $data = null, array $tabs = []): Collection
    {
        return Collection::make([
            'label' => Str::title($tab),
            'slug' => Str::slug($tab),
            'data' => $data,
            'tabs' => self::tabs($tabs),
        ]);
    }
}
