<?php

declare(strict_types=1);

namespace App\Enums\Resources;

enum ResourcesAddress: string
{
    case BASIC = 'basic';
    case ADMIN = 'admin';

    public function fields(): array
    {
        return match ($this) {
            self::BASIC => ['id', 'name', 'number', 'postcode', 'unit', 'floor', 'building', 'country_id', 'state_id', 'city_id'],
            self::ADMIN => ['*'],
        };
    }
}
