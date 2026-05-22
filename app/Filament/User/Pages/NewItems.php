<?php

namespace App\Filament\User\Pages;

use App\Models\Card;
use App\Models\PassKey;
use App\Models\Password;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;

class NewItems extends Page
{
    use InteractsWithActions;

    protected string $view = 'filament.user.pages.new-item';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPlus;

    protected static ?string $navigationLabel = 'New Item';

    // protected function getHeaderActions(): array
    // {
    //     return []; // header বাটন নেই
    // }

    public function getPublicKey(): string
    {
        return auth()->user()?->userKey?->public_key ?? '';
    }

    protected function getActions(): array
    {
        return [
            Action::make('login')
                ->modalHeading('Add Login')
                ->schema([
                    Hidden::make('encrypted_password'),
                    Hidden::make('iv'),
                    Hidden::make('encrypted_item_key'),
                    TextInput::make('name')->required(),
                    TextInput::make('username')->required(),
                    TextInput::make('password')->password()->revealable()->required()->dehydrated(false),
                ])
                ->modalWidth('md')
                ->action(function (array $data): void {
                    Password::create([
                        'user_id' => auth()->user()?->id,
                        'name' => $data['name'],
                        'username' => $data['username'],
                        'encrypted_password' => $data['encrypted_password'],
                        'iv' => $data['iv'],
                        'encrypted_item_key' => $data['encrypted_item_key'],
                    ]);

                    Notification::make()
                        ->title('Saved successfully')
                        ->success()
                        ->send();
                }),

            Action::make('passkey')
                ->modalHeading('Add Passkey')
                ->schema([
                    Hidden::make('encrypted_credential_id'),
                    Hidden::make('iv'),
                    Hidden::make('encrypted_item_key'),
                    TextInput::make('name')->required(),
                    TextInput::make('username')->required(),
                    TextInput::make('credential_id')->password()->revealable()->required()->dehydrated(false),
                ])
                ->modalWidth('md')
                ->action(function (array $data): void {
                    PassKey::create([
                        'user_id' => Auth::id(),
                        'name' => $data['name'],
                        'username' => $data['username'],
                        'encrypted_credential_id' => $data['encrypted_credential_id'],
                        'iv' => $data['iv'],
                        'encrypted_item_key' => $data['encrypted_item_key'],
                    ]);

                    Notification::make()
                        ->title('Saved successfully')
                        ->success()
                        ->send();
                }),

            Action::make('card')
                ->modalHeading('Add Card')
                ->schema([
                    Hidden::make('encrypted_cvv'),
                    Hidden::make('iv'),
                    Hidden::make('encrypted_item_key'),
                    TextInput::make('name')->required(),
                    TextInput::make('cardholder_name')->label('Cardholder Name')->required(),
                    TextInput::make('card_number')->label('Card Number')->required(),
                    TextInput::make('expiry')->label('Expiry (MM/YY)')->required(),
                    TextInput::make('cvv')->password()->revealable()->required()->dehydrated(false),
                ])
                ->modalWidth('md')
                ->action(function (array $data): void {
                    Card::create([
                        'user_id' => Auth::id(),
                        'name' => $data['name'],
                        'cardholder_name' => $data['cardholder_name'],
                        'card_number' => $data['card_number'],
                        'expiry' => $data['expiry'],
                        'encrypted_cvv' => $data['encrypted_cvv'],
                        'iv' => $data['iv'],
                        'encrypted_item_key' => $data['encrypted_item_key'],
                    ]);

                    Notification::make()
                        ->title('Saved successfully')
                        ->success()
                        ->send();
                }),

            // Action::make('identity')
            //     ->modalHeading('Add Identity')
            //     ->schema([
            //         TextInput::make('name')->required(),
            //         TextInput::make('full_name')->label('Full Name')->required(),
            //         TextInput::make('email')->email()->required(),
            //         TextInput::make('phone')->tel(),
            //         TextInput::make('national_id')->label('National ID / Passport'),
            //     ])
            //     ->action(fn (array $data) => NewItem::create([
            //         'type' => 'identity',
            //         'name' => $data['name'],
            //         'data' => [
            //             'full_name' => $data['full_name'],
            //             'email' => $data['email'],
            //             'phone' => $data['phone'],
            //             'national_id' => $data['national_id'],
            //         ],
            //     ])),

            // Action::make('secure_note')
            //     ->modalHeading('Add Secure Note')
            //     ->schema([
            //         TextInput::make('name')->label('Title')->required(),
            //         Textarea::make('content')->label('Note')->rows(5)->required(),
            //     ])
            //     ->action(fn (array $data) => NewItem::create([
            //         'type' => 'secure_note',
            //         'name' => $data['name'],
            //         'data' => ['content' => $data['content']],
            //     ])),
        ];
    }
}
