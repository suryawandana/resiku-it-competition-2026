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
            self::Deposit => 'fa-solid fa-recycle',
            self::Redemption => 'fa-solid fa-gift',
            self::Refund => 'fa-solid fa-rotate-left',
            self::Event => 'fa-solid fa-tree',
            self::Adjustment => 'fa-solid fa-gear',
        };
    }
}
