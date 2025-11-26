<?php

namespace App\Enums;

enum ProductStatus: string
{
    case DRAFT = 'draft';
    case ACTIVE = 'active';
    case DISCONTINUED = 'discontinued';

    public function getLabel(): string
    {
        return match ($this) {
            self::DRAFT => 'پیش‌نویس',
            self::ACTIVE => 'فعال',
            self::DISCONTINUED => 'توقف تولید',
        };
    }

    public function getLabelColor(): string
    {
        return match ($this) {
            self::DRAFT => 'secondary',
            self::ACTIVE => 'success',
            self::DISCONTINUED => 'danger',
        };
    }
}

