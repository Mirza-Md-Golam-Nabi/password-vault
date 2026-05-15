<?php

namespace App\Models;

use App\Enums\CardType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Card extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'id', 'user_id', 'name', 'card_type', 'encrypted_cardholder_name', 'cardholder_name_iv', 'encrypted_card_number', 'card_number_iv', 'last_four', 'encrypted_expiry', 'expiry_iv', 'encrypted_cvv', 'cvv_iv', 'encrypted_pin', 'pin_iv', 'encrypted_billing_address', 'billing_address_iv', 'encrypted_dek', 'dek_iv',
    ];

    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    protected function casts(): array
    {
        return [
            'card_type' => CardType::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
