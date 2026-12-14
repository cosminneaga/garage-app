<?php

declare(strict_types=1);

namespace App\Enums\Resources;

enum ResourcesContact: string
{
    case BASIC = 'basic';
    case ADMIN = 'admin';

    public function fields(): array
    {
        return match ($this) {
            self::BASIC => ['id', 'mobile', 'landline', 'email', 'url', 'info'],
            self::ADMIN => ['*'],
        };
    }
}
