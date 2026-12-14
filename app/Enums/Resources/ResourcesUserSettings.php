<?php

namespace App\Enums\Resources;

enum ResourcesUserSettings: string
{
    case BASIC = 'basic';
    case ADMIN = 'admin';

    public function fields(): array
    {
        return match ($this) {
            self::BASIC => ['id', 'default_company'],
            self::ADMIN => ['*'],
        };
    }
}
