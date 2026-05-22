<?php

namespace App\Filament\User\Pages;

use App\Models\PassKey;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;

class PasskeyManager extends Page
{
    protected string $view = 'filament.user.pages.passkey';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFingerPrint;

    protected static ?string $navigationLabel = 'Passkey Manager';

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
        return PassKey::query()
            ->forUser(Auth::id())
            ->when($this->search, fn ($q) =>
                $q->where(fn ($sub) =>
                    $sub->where('name', 'like', "%{$this->search}%")
                        ->orWhere('username', 'like', "%{$this->search}%")
                )
            )
            ->latest('id')
            ->select(['id', 'name', 'username', 'encrypted_credential_id', 'iv', 'encrypted_item_key'])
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
