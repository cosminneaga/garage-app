<?php

namespace App\Enums\Resources;

enum ResourcesCompany: string
{
    case BASIC = 'basic';
    case ADMIN = 'admin';

    public function fields(): array
    {
        return match ($this) {
            self::BASIC => ['id', 'contact_id', 'address_id', 'image_path', 'invoice_prefix', 'labour_rate_hourly', 'name', 'registration_number', 'tax_id', 'tax_value'],
            self::ADMIN => ['*'],
        };
    }
}
