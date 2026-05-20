<?php

namespace App\Filament\User\Resources\NewItems\Schemas;

use App\Enums\ItemType;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class NewItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('item_type')
                    ->required()
                    ->options(ItemType::class),

                Hidden::make('encrypted_password'),
                Hidden::make('password_iv'),
                Hidden::make('encrypted_dek'),
                Hidden::make('dek_iv'),

                TextInput::make('master_password')
                    ->label('Login Password')
                    ->password()
                    ->revealable()
                    ->required()
                    ->dehydrated(false),

                TextInput::make('name')
                    ->required()
                    ->helperText('e.g: Gmail, Netflix, etc...')
                    ->placeholder('Enter the Name'),

                TextInput::make('username')
                    ->label('User Name')
                    ->required(),

                TextInput::make('password')
                    ->label('Password')
                    ->required(),

                TextInput::make('url')
                    ->label('URL')
                    ->nullable()
                    ->helperText('e.g: https://gmail.com'),
            ]);
    }
}
