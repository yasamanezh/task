<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case MANAGER = 'manager';
    case STAFF = 'staff';

    public function permissions(): array
    {
        return match ($this) {
            self::ADMIN => ['*'],
            self::MANAGER => ['products.*', 'categories.*', 'stock.*'],
            self::STAFF => ['products.view', 'categories.view', 'stock.view'],
        };
    }
}

