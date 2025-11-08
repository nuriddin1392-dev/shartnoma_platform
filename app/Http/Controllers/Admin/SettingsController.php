<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting; // <-- Biz yaratgan Setting modelini import qilamiz

class SettingsController extends Controller
{
    /**
     * Admin panelidagi sozlamalar sahifasini ko'rsatadi.
     * Ma'lumotlar bazasidan joriy sozlamalarni oladi va ularni 'view'ga yuboradi.
     */
    public function index()
    {
        // Modelimizdagi 'getSettings' funksiyasi orqali yagona sozlamalar qatorini olamiz
        $settings = Setting::getSettings();

        // Olingan ma'lumotlarni 'admin.settings' nomli 'view'ga (HTML sahifaga) yuboramiz.
        // Bu 'view'ni biz keyingi qadamda yaratamiz.
        return view('admin.settings', compact('settings'));
    }

    /**
     * Admin panelidan kelgan yangi sozlamalarni saqlaydi.
     */
    public function update(Request $request)
    {
        // Formadan kelgan barcha ma'lumotlarni tekshiramiz (validatsiya)
        $validatedData = $request->validate([
            // Payme
            'payme_merchant_id' => 'nullable|string',
            'payme_key' => 'nullable|string',
            'payme_checkout_url' => 'nullable|string',
            'payme_return_url' => 'nullable|string',
            
            // Telegram
            'telegram_bot_token' => 'nullable|string',
            'telegram_chat_id' => 'nullable|string',
            
            // SMTP (Biz to'g'rilagan to'liq ro'yxat)
            'smtp_host' => 'nullable|string',
            'smtp_port' => 'nullable|string',
            'smtp_encryption' => 'nullable|string', 
            'smtp_username' => 'nullable|string',
            'smtp_password' => 'nullable|string',
        ]);

        // Yagona sozlamalar qatorini topamiz
        $settings = Setting::getSettings();

        // Va uni yangi ma'lumotlar bilan yangilaymiz (saqlaymiz)
        $settings->update($validatedData);

        // Adminni yana o'sha sahifaga, "Muvaffaqiyatli saqlandi" xabari bilan qaytaramiz
        return redirect()->back()->with('success', 'Sozlamalar muvaffaqiyatli saqlandi!');
    }
}