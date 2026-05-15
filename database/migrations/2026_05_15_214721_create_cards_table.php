<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name'); // e.g. "DBBL Visa Card"
            $table->string('card_type')->nullable(); // visa | mastercard | amex

            // Encrypted fields
            $table->text('encrypted_cardholder_name')->nullable();
            $table->string('cardholder_name_iv')->nullable();

            $table->text('encrypted_card_number'); // full card number encrypted
            $table->string('card_number_iv');

            // last 4 digits plaintext — for UI view
            $table->string('last_four', 4)->nullable();

            $table->text('encrypted_expiry'); // MM/YY encrypted
            $table->string('expiry_iv');

            $table->text('encrypted_cvv');
            $table->string('cvv_iv');

            $table->text('encrypted_pin')->nullable();
            $table->string('pin_iv')->nullable();

            $table->text('encrypted_billing_address')->nullable();
            $table->string('billing_address_iv')->nullable();

            // DEK — এই card এর জন্য dedicated encryption key
            $table->text('encrypted_dek');
            $table->string('dek_iv');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
