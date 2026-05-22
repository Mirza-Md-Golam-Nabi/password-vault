<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Card extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'cardholder_name',
        'card_number',
        'expiry',
        'encrypted_cvv',
        'iv',
        'encrypted_item_key',
    ];

    protected $hidden = [
        'encrypted_cvv',
        'encrypted_item_key',
        'iv',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser(Builder $query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
