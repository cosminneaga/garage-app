<?php

declare(strict_types=1);

namespace App\Enums\Resources;

use App\Enums\Traits\HasTabs;

enum ResourcesUser: string
{
    use HasTabs;

    case BASIC = 'basic';
    case PROFILE = 'profile';
    case ADMIN = 'admin';

    public function fields(): array
    {
        return match ($this) {
            self::BASIC => ['id', 'name', 'email', 'active'],
            self::PROFILE => ['id', 'name', 'email', 'image_path'],
            self::ADMIN => ['*'],
        };
    }
}
