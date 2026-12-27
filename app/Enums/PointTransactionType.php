<?php

namespace App\Enums;

enum PointTransactionType: string
{
    case Deposit = 'deposit';
    case Redemption = 'redemption';
    case Refund = 'refund';
    case Event = 'event';
    case Adjustment = 'adjustment';

    public function label(): string
    {
        return match ($this) {
            self::Deposit => 'Setor Sampah',
            self::Redemption => 'Penukaran Hadiah',
            self::Refund => 'Pengembalian Poin',
            self::Event => 'Event Komunitas',
            self::Adjustment => 'Penyesuaian',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Deposit => 'recycle',
            self::Redemption => 'gift',
            self::Refund => 'rotate-left',
            self::Event => 'tree',
            self::Adjustment => 'gear',
        };
    }
}
