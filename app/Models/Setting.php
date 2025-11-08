<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    /**
     * Barcha maydonlarni o'zgartirishga ruxsat beramiz.
     */
    protected $guarded = [];

    /**
     * Yagona sozlamalar qatorini topish yoki yaratish.
     */
public static function getSettings()
    {
        // Birinchi sozlamani topishga harakat qiladi, 
        // agar topilmasa, yangisini bo'sh (NULL) qiymatlar bilan yaratadi.
        return static::firstOrCreate([], [
            'payme_merchant_id' => null, // <-- TO'G'RILANDI
            'payme_key' => null,         // <-- TO'G'RILANDI
            'smtp_host' => null,         // <-- TO'G'RILANDI
            'smtp_port' => null,         // <-- TO'G'RILANDI
        ]);
    }
    /**
     * Ommaviy to'ldirishga ruxsat etilgan maydonlar.
     */
    protected $fillable = [
        // Payme
        'payme_merchant_id',
        'payme_key',
        'payme_checkout_url',
        'payme_return_url',

        // Telegram
        'telegram_bot_token',
        'telegram_chat_id',

        // SMTP (Email)
        'smtp_host',
        'smtp_port',
        'smtp_encryption',
        'smtp_username',
        'smtp_password',
    ];
}