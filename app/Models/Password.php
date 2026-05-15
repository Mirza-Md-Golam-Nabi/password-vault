<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Password extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'name', 'url', 'username', 'encrypted_password', 'password_iv', 'encrypted_dek', 'dek_iv'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getMaskedEncryptedPasswordAttribute(): string
    {
        if (! $this->encrypted_password) {
            return 'N/A';
        }

        return str_repeat('•', min(24, strlen($this->encrypted_password)));
    }

    public function getMaskedDekAttribute(): string
    {
        if (! $this->encrypted_dek) {
            return 'N/A';
        }

        return str_repeat('•', min(24, strlen($this->encrypted_dek)));
    }
}
