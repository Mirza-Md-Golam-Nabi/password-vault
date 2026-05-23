<?php
namespace App\Filament\User\Pages;

use App\Models\Password;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use UnitEnum;

class PasswordManager extends Page
{
    use InteractsWithActions;

    protected string $view = 'filament.user.pages.password';

    protected static string|UnitEnum|null $navigationGroup = 'Vault';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-key';

    protected static ?string $navigationLabel = 'Password Manager';

    protected ?string $heading = '';

    public string $search = '';

    public ?int $selectedItemId = null;

    public function selectItem(int $id): void
    {
        $this->selectedItemId = $id;
    }

    public function getPublicKey(): string
    {
        return auth()->user()?->userKey?->public_key ?? '';
    }

    protected function getActions(): array
    {
        return [
            Action::make('edit')
                ->modalHeading('Edit Login')
                ->schema([
                    Hidden::make('encrypted_password'),
                    Hidden::make('iv'),
                    Hidden::make('encrypted_item_key'),
                    TextInput::make('name')->required(),
                    TextInput::make('username')->required(),
                    TextInput::make('password')->password()->revealable()->required(),
                ])
                ->fillForm(function (array $arguments): array {
                    $item = Password::find($arguments['id']);
                    return [
                        'name'               => $item?->name ?? '',
                        'username'           => $item?->username ?? '',
                        'encrypted_password' => $item?->encrypted_password ?? '',
                        'iv'                 => $item?->iv ?? '',
                        'encrypted_item_key' => $item?->encrypted_item_key ?? '',
                    ];
                })
                ->modalWidth('md')
                ->action(function (array $data, array $arguments): void {
                    Password::where('id', $arguments['id'])
                        ->forUser(Auth::id())
                        ->update([
                            'name'               => $data['name'],
                            'username'           => $data['username'],
                            'encrypted_password' => $data['encrypted_password'],
                            'iv'                 => $data['iv'],
                            'encrypted_item_key' => $data['encrypted_item_key'],
                        ]);

                    unset($this->items, $this->selectedItem);

                    Notification::make()
                        ->title('Updated successfully')
                        ->success()
                        ->send();
                }),

            Action::make('delete')
                ->modalHeading('Delete Item')
                ->modalDescription('Are you sure you want to delete this item?')
                ->modalSubmitActionLabel('Yes, delete')
                ->color('danger')
                ->requiresConfirmation()
                ->action(function (array $arguments): void {
                    Password::query()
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
        return Password::query()
            ->where('user_id', Auth::id())
            ->when($this->search, fn($q) => $q->where(fn($sub) => $sub->where('name', 'like', "%{$this->search}%")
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

        return Password::query()
            ->where('id', $this->selectedItemId)
            ->where('user_id', Auth::id())
            ->select(['id', 'name', 'username', 'encrypted_password', 'iv', 'encrypted_item_key', 'updated_at'])
            ->first();
    }
}
