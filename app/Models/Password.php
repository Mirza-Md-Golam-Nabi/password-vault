<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Password extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'name', 'username', 'encrypted_password', 'iv', 'encrypted_item_key'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
