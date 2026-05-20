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

    public $search = '';

    public $selectedItemId = null;

    public $revealPassword = false;

    public function selectItem($id)
    {
        $this->selectedItemId = $id;
        $this->revealPassword = false; // নতুন আইটেম সিলেক্ট হলে পাসওয়ার্ড হাইড থাকবে
    }

    public function togglePassword()
    {
        $this->revealPassword = ! $this->revealPassword;
    }

    /**
     * বাম পাশের আইটেম লিস্ট (Computed)
     * এটি শুধুমাত্র পেজ লোড হলে এবং সার্চ চেঞ্জ হলে রান করবে।
     */
    #[Computed]
    public function items()
    {
        return Password::query()
            ->where('user_id', Auth::id())
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('url', 'like', '%' . $this->search . '%')
                        ->orWhere('username', 'like', '%' . $this->search . '%');
                });
            })
            ->latest('id')
            ->select([
                'id', 'name', 'username', 'url',
                'encrypted_password', 'password_iv',
                'encrypted_dek', 'dek_iv',
            ])
            ->get();
    }

    /**
     * ডান পাশের সিঙ্গেল সিলেক্টেড আইটেম (Computed)
     * যখনই আইটেম ক্লিক করবেন, শুধু এই ১টি ডেটা আলাদাভাবে কোয়েরি হবে।
     */
    #[Computed]
    public function selectedItem()
    {
        if (! $this->selectedItemId) {
            return null;
        }

        return Password::query()
            ->where('user_id', Auth::id())
            ->select([
                'id', 'name', 'username', 'url',
                'encrypted_password', 'password_iv',
                'encrypted_dek', 'dek_iv',
            ])
            ->find($this->selectedItemId);
    }
}
