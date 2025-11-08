<?php

namespace App\Services;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage; // Fayl boshqaruvi uchun

class TelegramService
{
    private $token;
    private $chatId;
    private $apiUrl;

    public function __construct()
    {
        // Admin panelda kiritilgan sozlamalarni olamiz
        // Buni ishga tushirish uchun biz keyingi qadamda Middleware yaratamiz
        $this->token = Config::get('services.telegram.token'); 
        $this->chatId = Config::get('services.telegram.chat_id');
        
        $this->apiUrl = 'https://api.telegram.org/bot' . $this->token;

        if (empty($this->token) || empty($this->chatId)) {
            Log::warning('TelegramService: Token yoki Chat ID sozlamalarda kiritilmagan.');
        }
    }

    /**
     * Oddiy matn xabarini guruhga yuboradi.
     */
    public function sendMessage(string $message): bool
    {
        if (empty($this->token) || empty($this->chatId)) {
            return false;
        }

        $response = Http::post($this->apiUrl . '/sendMessage', [
            'chat_id' => $this->chatId,
            'text' => $message,
            'parse_mode' => 'HTML',
        ]);

        if (!$response->successful()) {
            Log::error('TelegramService: Xabar yuborilmadi. Javob: ' . $response->body());
        }
        return $response->successful();
    }

    /**
     * Faylni (PDF) guruhga yuboradi.
     *
     * @param string $path PDF faylning storage/app/public ichidagi manzili
     * @param string $caption Xabar matni
     * @return bool
     */
    public function sendDocument(string $path, string $caption): bool
    {
        if (empty($this->token) || empty($this->chatId)) {
            return false;
        }

        try {
            // Faylni o'qiymiz (masalan, 'contracts/QT00001_fayl.pdf')
            $response = Http::attach(
                'document', 
                Storage::disk('public')->get($path), // Faylning o'zini
                basename($path) // Faylning nomi
            )->post($this->apiUrl . '/sendDocument', [
                'chat_id' => $this->chatId,
                'caption' => $caption,
            ]);

            if (!$response->successful()) {
                Log::error('TelegramService: Hujjat yuborilmadi. Javob: ' . $response->body());
            }
            return $response->successful();

        } catch (\Exception $e) {
            Log::error('TelegramService Xatosi: ' . $e->getMessage());
            return false;
        }
    }
}