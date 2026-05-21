<?php

namespace App\Filament\User\Pages\Auth;

use App\Models\User;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();

        $user = User::where('email', $data['email'])->first();

        if ($user && ! $user->isActive()) {
            throw ValidationException::withMessages([
                'data.email' => 'Your account is inactive. Please contact support.',
            ]);
        }

        $response = parent::authenticate();

        $userKey = $user?->userKey;
        // Authentication succeeded — send ZK key data to JS before the redirect
        if ($response !== null && $userKey) {
            $this->dispatch('zk-data',
                salt: $userKey->salt,
                encrypted_private_key: $userKey->encrypted_private_key,
                private_key_iv: $userKey->private_key_iv,
            );
        }

        return $response;
    }

    public function mount(): void
    {
        parent::mount();

        $this->form->fill([
            'email' => 'user@example.com',
            'password' => 'password',
        ]);
    }
}
