<?php

namespace App\Models;

use App\Enums\SharedItemStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SharedItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'shareable_type',
        'shareable_id',
        'owner_id',
        'recipient_id',
        'encrypted_item_key',
        'status',
        'expires_at',
    ];

    protected $casts = [
        'status'     => SharedItemStatus::class,
        'expires_at' => 'datetime',
    ];

    public function shareable(): MorphTo
    {
        return $this->morphTo();
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function isActive(): bool
    {
        return $this->status === SharedItemStatus::Active
            && ($this->expires_at === null || $this->expires_at->isFuture());
    }
}
