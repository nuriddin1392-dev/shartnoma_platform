<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting; // Bizning sozlamalar modelimiz
use Illuminate\Support\Facades\Config; // Laravel konfiguratsiyasini o'zgartirish uchun
use Illuminate\Support\Facades\Schema; // Bazani tekshirish uchun

class LoadSettings
{
    /**
     * Har bir so'rovda bazadan sozlamalarni olib,
     * Laravelning asosiy konfiguratsiyasiga yuklaydi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Bu `migrate` paytida xato bermasligi uchun tekshiramiz
        if (Schema::hasTable('settings')) {
            $settings = Setting::getSettings(); // Biz avval yaratgan funksiya
            
            if ($settings) {
                // 1. SMTP (Email) sozlamalarini Laravelga yuklash
                Config::set('mail.mailers.smtp.host', $settings->smtp_host);
                Config::set('mail.mailers.smtp.port', $settings->smtp_port);
                Config::set('mail.mailers.smtp.encryption', $settings->smtp_encryption);
                Config::set('mail.mailers.smtp.username', $settings->smtp_username);
                Config::set('mail.mailers.smtp.password', $settings->smtp_password);
                Config::set('mail.from.address', $settings->smtp_username); // Xat kimdan kelishi
                Config::set('mail.from.name', 'MDOMOI Shartnoma Platformasi');

                // 2. Telegram sozlamalarini app konfiguratsiyasiga yuklash
                Config::set('services.telegram.token', $settings->telegram_bot_token);
                Config::set('services.telegram.chat_id', $settings->telegram_chat_id);
            }
        }

        return $next($request);
    }
}