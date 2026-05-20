<?php

namespace App\Filament\User\Resources\NewItems;

use App\Filament\User\Resources\NewItems\Pages\CreateNewItem;
use App\Filament\User\Resources\NewItems\Schemas\NewItemForm;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class NewItemResource extends Resource
{
    protected static ?string $navigationLabel = 'New Item';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return NewItemForm::configure($schema);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => CreateNewItem::route('/create'),
        ];
    }
}
