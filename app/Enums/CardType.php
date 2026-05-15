<?php

namespace App\Enums;

enum CardType: string
{
    case Visa = 'visa';
    case Master = 'master';
    case Amex = 'amex';

    public function getLabel(): string
    {
        return match ($this) {
            self::Visa => 'Visa Card',
            self::Master => 'Master Card',
            self::Amex => 'Amex Card',
        };
    }
}
