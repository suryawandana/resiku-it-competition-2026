<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case BankTransfer = 'bank_transfer';
    case Qris = 'qris';
    case CashOnPickup = 'cash_on_pickup';

    public function label(): string
    {
        return match ($this) {
            self::BankTransfer => 'Transfer Bank',
            self::Qris => 'QRIS',
            self::CashOnPickup => 'Bayar di Tempat',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::BankTransfer => 'fa-solid fa-building-columns',
            self::Qris => 'fa-solid fa-qrcode',
            self::CashOnPickup => 'fa-solid fa-store',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::BankTransfer => 'Transfer ke rekening bank resmi Bank Sampah Resiku.',
            self::Qris => 'Pindai kode QRIS saat membayar di Bank Sampah Resiku.',
            self::CashOnPickup => 'Bayar tunai saat mengambil pesanan di Bank Sampah Resiku.',
        };
    }
}
