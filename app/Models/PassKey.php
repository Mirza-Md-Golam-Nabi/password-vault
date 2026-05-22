<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PassKey extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'username',
        'encrypted_credential_id',
        'iv',
        'encrypted_item_key',
    ];

    protected $hidden = [
        'encrypted_credential_id',
        'encrypted_item_key',
        'iv',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser(Builder $query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
