<?php

namespace App\Filament\User\Pages;

use App\Enums\SharedItemStatus;
use App\Models\Card;
use App\Models\PassKey;
use App\Models\Password;
use App\Models\SharedItem;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use UnitEnum;

class SharedItems extends Page
{
    use InteractsWithActions;
    protected string $view = 'filament.user.pages.shared-items';

    protected static string|UnitEnum|null $navigationGroup = 'Tools';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static ?string $navigationLabel = 'Shared Items';

    protected ?string $heading = '';

    public string $activeTab    = 'with_me';
    public string $activeSubTab = 'all';
    public ?int   $selectedShareId = null;

    private array $typeMap = [
        'password' => Password::class,
        'passkey'  => PassKey::class,
        'card'     => Card::class,
    ];

    public function switchTab(string $tab): void
    {
        $this->activeTab       = $tab;
        $this->activeSubTab    = 'all';
        $this->selectedShareId = null;
        unset($this->sharedWithMe, $this->sharedWithOthers, $this->selectedShare);
    }

    public function switchSubTab(string $tab): void
    {
        $this->activeSubTab    = $tab;
        $this->selectedShareId = null;
        unset($this->sharedWithMe, $this->sharedWithOthers, $this->selectedShare);
    }

    public function selectShare(int $id): void
    {
        $this->selectedShareId = $id;
        unset($this->selectedShare);
    }

    protected function getActions(): array
    {
        return [
            Action::make('revokeShare')
                ->modalHeading('Revoke Share')
                ->modalDescription('Are you sure you want to revoke access for this share?')
                ->modalSubmitActionLabel('Yes, revoke')
                ->color('danger')
                ->requiresConfirmation()
                ->action(function (array $arguments): void {
                    SharedItem::query()
                        ->where('id', $arguments['id'])
                        ->where('owner_id', Auth::id())
                        ->update(['status' => SharedItemStatus::Revoked->value]);

                    $this->selectedShareId = null;
                    unset($this->sharedWithOthers, $this->selectedShare);

                    Notification::make()
                        ->title('Share revoked successfully')
                        ->success()
                        ->send();
                }),
        ];
    }

    #[Computed]
    public function sharedWithMe()
    {
        $query = SharedItem::query()
            ->where('recipient_id', Auth::id())
            ->where('status', SharedItemStatus::Active->value)
            ->with(['shareable', 'owner'])
            ->latest('id');

        if ($this->activeSubTab !== 'all' && isset($this->typeMap[$this->activeSubTab])) {
            $query->where('shareable_type', $this->typeMap[$this->activeSubTab]);
        }

        return $query->get();
    }

    #[Computed]
    public function sharedWithOthers()
    {
        $query = SharedItem::query()
            ->where('owner_id', Auth::id())
            ->with(['shareable', 'recipient'])
            ->latest('id');

        if ($this->activeSubTab !== 'all' && isset($this->typeMap[$this->activeSubTab])) {
            $query->where('shareable_type', $this->typeMap[$this->activeSubTab]);
        }

        return $query->get();
    }

    #[Computed]
    public function selectedShare()
    {
        if (! $this->selectedShareId) {
            return null;
        }

        return SharedItem::query()
            ->where('id', $this->selectedShareId)
            ->where('recipient_id', Auth::id())
            ->where('status', SharedItemStatus::Active->value)
            ->with(['shareable', 'owner'])
            ->first();
    }
}
