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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            
            // Payme Sozlamalari
            $table->string('payme_merchant_id')->nullable();
            $table->string('payme_key')->nullable();
            $table->string('payme_checkout_url')->nullable();
            $table->string('payme_return_url')->nullable();
            
            // Telegram Sozlamalari
            $table->string('telegram_bot_token')->nullable();
            $table->string('telegram_chat_id')->nullable();
            
            // SMTP (Email) Sozlamalari
            $table->string('smtp_host')->nullable();
            $table->string('smtp_port')->nullable();
            $table->string('smtp_encryption')->nullable();
            $table->string('smtp_username')->nullable();
            $table->string('smtp_password')->nullable();
            
            $table->timestamps();
        });
    }
};
