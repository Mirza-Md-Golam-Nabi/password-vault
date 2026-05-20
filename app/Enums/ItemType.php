<?php

namespace App\Enums;

use App\Models\Card;
use App\Models\Password;
use Filament\Support\Contracts\HasLabel;

enum ItemType: string implements HasLabel
{
    case Password = 'password';
    case Card = 'card';

    public function modelClass(): string
    {
        return match ($this) {
            self::Password => Password::class,
            self::Card => Card::class,
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::Password => 'Password',
            self::Card => 'Card',
        };
    }
}
