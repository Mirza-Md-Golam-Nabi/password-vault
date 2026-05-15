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
        Schema::create('passwords', function (Blueprint $table) {
            $table->id();

            // Ownership
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name'); // "Gmail", "Netflix"
            $table->string('url')->nullable(); // autofill matching এর জন্য

            $table->string('username')->nullable();

            // AES-256-GCM encrypted password (base64 encoded ciphertext)
            $table->text('encrypted_password')->nullable();

            // IV (Initialization Vector) for encrypted_password — প্রতি encrypt এ নতুন
            $table->string('password_iv')->nullable(); // base64, 12 bytes for GCM

            // Data Encryption Key — MEK (Master Encryption Key) দিয়ে wrap করা
            // প্রতিটি item এর আলাদা DEK থাকে
            $table->text('encrypted_dek');

            // IV for DEK encryption
            $table->string('dek_iv'); // base64, 12 bytes for GCM

            // Soft delete — trash feature এর জন্য
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passwords');
    }
};
