<?php

namespace App\Filament\User\Pages;

use App\Models\Card;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use UnitEnum;

class CardManager extends Page
{
    use InteractsWithActions;

    protected string $view = 'filament.user.pages.card';

    protected static string|UnitEnum|null $navigationGroup = 'Vault';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?string $navigationLabel = 'Card Manager';

    protected ?string $heading = '';

    public string $search = '';

    public ?int $selectedItemId = null;

    public function selectItem(int $id): void
    {
        $this->selectedItemId = $id;
    }

    public function getPublicKey(): string
    {
        return Auth::user()?->userKey?->public_key ?? '';
    }

    protected function getActions(): array
    {
        return [
            Action::make('edit')
                ->modalHeading('Edit Card')
                ->schema([
                    Hidden::make('encrypted_cvv'),
                    Hidden::make('iv'),
                    Hidden::make('encrypted_item_key'),
                    TextInput::make('name')->required(),
                    TextInput::make('cardholder_name')->label('Cardholder Name')->required(),
                    TextInput::make('card_number')->label('Card Number')->required(),
                    TextInput::make('expiry')->label('Expiry (MM/YY)')->required(),
                    TextInput::make('cvv')->password()->revealable()->required(),
                ])
                ->fillForm(function (array $arguments): array {
                    $item = Card::query()->find($arguments['id']);
                    return [
                        'name'            => $item?->name ?? '',
                        'cardholder_name' => $item?->cardholder_name ?? '',
                        'card_number'     => $item?->card_number ?? '',
                        'expiry'          => $item?->expiry ?? '',
                        'encrypted_cvv'   => $item?->encrypted_cvv ?? '',
                        'iv'              => $item?->iv ?? '',
                        'encrypted_item_key' => $item?->encrypted_item_key ?? '',
                    ];
                })
                ->modalWidth('md')
                ->action(function (array $data, array $arguments): void {
                    Card::query()
                        ->where('id', $arguments['id'])
                        ->forUser(Auth::id())
                        ->update([
                            'name'            => $data['name'],
                            'cardholder_name' => $data['cardholder_name'],
                            'card_number'     => $data['card_number'],
                            'expiry'          => $data['expiry'],
                            'encrypted_cvv'   => $data['encrypted_cvv'],
                            'iv'              => $data['iv'],
                            'encrypted_item_key' => $data['encrypted_item_key'],
                        ]);

                    unset($this->items, $this->selectedItem);

                    Notification::make()
                        ->title('Updated successfully')
                        ->success()
                        ->send();
                }),

            Action::make('delete')
                ->modalHeading('Delete Card')
                ->modalDescription('Are you sure you want to delete this item?')
                ->modalSubmitActionLabel('Yes, delete')
                ->color('danger')
                ->requiresConfirmation()
                ->action(function (array $arguments): void {
                    Card::query()
                        ->forUser(Auth::id())
                        ->where('id', $arguments['id'])
                        ->delete();

                    $this->selectedItemId = null;
                    unset($this->items, $this->selectedItem);

                    Notification::make()
                        ->title('Deleted successfully')
                        ->success()
                        ->send();
                }),
        ];
    }

    #[Computed]
    public function items()
    {
        return Card::query()
            ->forUser(Auth::id())
            ->when($this->search, fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', "%{$this->search}%")
                ->orWhere('cardholder_name', 'like', "%{$this->search}%")
            ))
            ->latest('id')
            ->select(['id', 'name', 'cardholder_name', 'card_number', 'expiry', 'encrypted_cvv', 'iv', 'encrypted_item_key'])
            ->get();
    }

    #[Computed]
    public function selectedItem()
    {
        if (! $this->selectedItemId) {
            return null;
        }

        return Card::query()
            ->where('id', $this->selectedItemId)
            ->forUser(Auth::id())
            ->select(['id', 'name', 'cardholder_name', 'card_number', 'expiry', 'encrypted_cvv', 'iv', 'encrypted_item_key', 'updated_at'])
            ->first();
    }
}
