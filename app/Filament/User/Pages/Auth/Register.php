<?php

namespace App\Filament\User\Pages\Auth;

use App\Enums\UserType;
use App\Models\User;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Schema;

class Register extends BaseRegister
{
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getNameFormComponent(),
            $this->getEmailFormComponent(),
            $this->getPasswordFormComponent(),
            $this->getPasswordConfirmationFormComponent(),
            Hidden::make('salt'),
            Hidden::make('public_key'),
            Hidden::make('encrypted_private_key'),
            Hidden::make('private_key_iv'),
        ]);
    }

    protected function handleRegistration(array $data): User
    {
        $user = $this->getUserModel()::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'status' => true,
            'user_type' => UserType::User,
        ]);

        $user->userKey()->create([
            'salt' => $data['salt'],
            'public_key' => $data['public_key'],
            'encrypted_private_key' => $data['encrypted_private_key'],
            'private_key_iv' => $data['private_key_iv'],
        ]);

        return $user;
    }
}
