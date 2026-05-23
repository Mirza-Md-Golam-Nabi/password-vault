<?php

namespace App\Filament\User\Pages;

use App\Enums\SharedItemStatus;
use App\Models\SharedItem;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use UnitEnum;

class SharedItems extends Page
{
    protected string $view = 'filament.user.pages.shared-items';

    protected static string|UnitEnum|null $navigationGroup = 'Tools';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static ?string $navigationLabel = 'Shared Items';

    protected ?string $heading = '';

    public string $activeTab = 'with_me';

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    #[Computed]
    public function sharedWithMe()
    {
        return SharedItem::query()
            ->where('recipient_id', Auth::id())
            ->where('status', SharedItemStatus::Active)
            ->with(['shareable', 'owner'])
            ->latest('id')
            ->get();
    }

    #[Computed]
    public function sharedWithOthers()
    {
        return SharedItem::query()
            ->where('owner_id', Auth::id())
            ->with(['shareable', 'recipient'])
            ->latest('id')
            ->get();
    }
}
