<?php

namespace App\Enums;

enum StockMovementType: string
{
    case INBOUND = 'inbound';
    case OUTBOUND = 'outbound';
    case ADJUSTMENT = 'adjustment';

    public function direction(): int
    {
        return match ($this) {
            self::INBOUND => 1,
            self::OUTBOUND => -1,
            self::ADJUSTMENT => 0,
        };
    }
}

