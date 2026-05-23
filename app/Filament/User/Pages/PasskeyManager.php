<?php

namespace App\Filament\User\Pages;

use App\Enums\SharedItemStatus;
use App\Models\PassKey;
use App\Models\SharedItem;
use App\Models\User;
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

class PasskeyManager extends Page
{
    use InteractsWithActions;

    protected string $view = 'filament.user.pages.passkey';

    protected static string|UnitEnum|null $navigationGroup = 'Vault';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFingerPrint;

    protected static ?string $navigationLabel = 'Passkey Manager';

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

    public function getRecipientPublicKey(string $email): array
    {
        $user = User::query()
            ->where('email', $email)
            ->where('id', '!=', Auth::id())
            ->first();

        if (! $user) {
            return ['error' => 'User not found.'];
        }

        if (! $user->userKey?->public_key) {
            return ['error' => 'This user has no encryption key.'];
        }

        return [
            'id'         => $user->id,
            'public_key' => $user->userKey->public_key,
        ];
    }

    public function notifyError(string $message): void
    {
        Notification::make()->title($message)->danger()->send();
    }

    protected function getActions(): array
    {
        return [
            Action::make('edit')
                ->modalHeading('Edit Passkey')
                ->schema([
                    Hidden::make('encrypted_credential_id'),
                    Hidden::make('iv'),
                    Hidden::make('encrypted_item_key'),
                    TextInput::make('name')->required(),
                    TextInput::make('username')->required(),
                    TextInput::make('credential_id')->label('Credential ID')->password()->revealable()->required(),
                ])
                ->fillForm(function (array $arguments): array {
                    $item = PassKey::query()->find($arguments['id']);
                    return [
                        'name'                    => $item?->name ?? '',
                        'username'                => $item?->username ?? '',
                        'encrypted_credential_id' => $item?->encrypted_credential_id ?? '',
                        'iv'                      => $item?->iv ?? '',
                        'encrypted_item_key'      => $item?->encrypted_item_key ?? '',
                    ];
                })
                ->modalWidth('md')
                ->action(function (array $data, array $arguments): void {
                    PassKey::query()
                        ->where('id', $arguments['id'])
                        ->forUser(Auth::id())
                        ->update([
                            'name'                    => $data['name'],
                            'username'                => $data['username'],
                            'encrypted_credential_id' => $data['encrypted_credential_id'],
                            'iv'                      => $data['iv'],
                            'encrypted_item_key'      => $data['encrypted_item_key'],
                        ]);

                    unset($this->items, $this->selectedItem);

                    Notification::make()
                        ->title('Updated successfully')
                        ->success()
                        ->send();
                }),

            Action::make('share')
                ->modalHeading('Share Passkey')
                ->schema([
                    Hidden::make('recipient_id'),
                    Hidden::make('re_encrypted_item_key'),
                    Hidden::make('encrypted_item_key'),
                    TextInput::make('email')
                        ->label('Recipient Email')
                        ->email()
                        ->required(),
                ])
                ->fillForm(function (array $arguments): array {
                    $item = PassKey::query()->find($arguments['id']);
                    return [
                        'encrypted_item_key' => $item?->encrypted_item_key ?? '',
                    ];
                })
                ->modalWidth('md')
                ->action(function (array $data, array $arguments): void {
                    SharedItem::create([
                        'shareable_type'     => PassKey::class,
                        'shareable_id'       => $arguments['id'],
                        'owner_id'           => Auth::id(),
                        'recipient_id'       => $data['recipient_id'],
                        'encrypted_item_key' => $data['re_encrypted_item_key'],
                        'status'             => SharedItemStatus::Active->value,
                    ]);

                    Notification::make()
                        ->title('Shared successfully')
                        ->success()
                        ->send();
                }),

            Action::make('delete')
                ->modalHeading('Delete Passkey')
                ->modalDescription('Are you sure you want to delete this item?')
                ->modalSubmitActionLabel('Yes, delete')
                ->color('danger')
                ->requiresConfirmation()
                ->action(function (array $arguments): void {
                    PassKey::query()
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
        return PassKey::query()
            ->forUser(Auth::id())
            ->when($this->search, fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', "%{$this->search}%")
                ->orWhere('username', 'like', "%{$this->search}%")
            ))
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

        return PassKey::query()
            ->where('id', $this->selectedItemId)
            ->forUser(Auth::id())
            ->select(['id', 'name', 'username', 'encrypted_credential_id', 'iv', 'encrypted_item_key', 'updated_at'])
            ->first();
    }
}
