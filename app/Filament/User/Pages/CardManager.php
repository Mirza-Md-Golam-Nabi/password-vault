<?php

namespace App\Filament\User\Pages;

use App\Models\Card;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;

class CardManager extends Page
{
    protected string $view = 'filament.user.pages.card';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?string $navigationLabel = 'Card Manager';

    protected ?string $heading = '';

    public string $search = '';

    public ?int $selectedItemId = null;

    public function selectItem(int $id): void
    {
        $this->selectedItemId = $id;
    }

    #[Computed]
    public function items()
    {
        return Card::query()
            ->forUser(Auth::id())
            ->when($this->search, fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', "%{$this->search}%")
                ->orWhere('cardholder_name', 'like', "%{$this->search}%")
            )
            )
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

        return $this->items->firstWhere('id', $this->selectedItemId);
    }
}
