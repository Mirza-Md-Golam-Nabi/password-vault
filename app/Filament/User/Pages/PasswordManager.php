<?php

namespace App\Filament\User\Pages;

use App\Models\Password;
use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;

class PasswordManager extends Page
{
    protected string $view = 'filament.user.pages.password';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-key';

    protected static ?string $navigationLabel = 'Password Manager';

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
        return Password::query()
            ->where('user_id', Auth::id())
            ->when($this->search, fn ($q) =>
                $q->where(fn ($sub) =>
                    $sub->where('name', 'like', "%{$this->search}%")
                        ->orWhere('username', 'like', "%{$this->search}%")
                )
            )
            ->latest('id')
            ->select(['id', 'name', 'username', 'encrypted_password', 'iv', 'encrypted_item_key'])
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
