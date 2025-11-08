<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Setting;
use App\Services\TelegramService; // Telegram
use App\Mail\ContractMailable; // Email
use App\Http\Controllers\Admin\ContractDashboardController; // PDF generatsiya qilish uchun
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class PaymeController extends Controller
{
    /**
     * Payme Callback so'rovlarini qabul qiladi va ishlaydi.
     */
    public function handleCallback(Request $request, TelegramService $telegramService)
    {
        // 1. Sozlamalarni yuklab olish
        $settings = Setting::getSettings();
        $paymeKey = $settings->payme_key;

        // 2. Payme'dan kelgan so'rovni olish
        $data = $request->json()->all();
        $headers = $request->headers;

        // 3. Xavfsizlikni tekshirish (Authorization)
        // Payme Basic Auth orqali Merchant ID:KEY formatida kalit yuboradi
        $authHeader = $headers->get('Authorization');
        
        if (!$authHeader || strpos($authHeader, 'Basic ') !== 0) {
            return response()->json(['error' => 'Unauthorized: Invalid header'], 401);
        }

        $basicAuth = substr($authHeader, 6);
        $credentials = base64_decode($basicAuth);

        // Merchant ID:KEY formatida bo'lishi kerak. Biz faqat KEY'ni tekshiramiz
        list($merchantId, $key) = explode(':', $credentials, 2);

        if ($key !== $paymeKey) {
            Log::error("Payme Callback: Noto'g'ri maxfiy kalit. Tizim kaliti: $paymeKey, Kelgan kalit: $key");
            return response()->json(['error' => 'Unauthorized: Invalid key'], 401);
        }

        // 4. METODNI AJRATISH (CheckPerformTransaction, PerformTransaction)
        $method = $data['method'] ?? null;
        $params = $data['params'] ?? [];
        $id = $data['id'] ?? null;

        $response = [];

        switch ($method) {
            case 'CheckPerformTransaction':
                $response = $this->checkPerformTransaction($params);
                break;
            case 'PerformTransaction':
                $response = $this->performTransaction($params, $telegramService); // TelegramService'ni yuboramiz
                break;
            case 'CancelTransaction':
                // Bekor qilish mantiqi (Hozircha o'tkazib yuboramiz)
                $response = ['success' => true]; 
                break;
            default:
                $response = ['error' => 'Method not found'];
                break;
        }

        // 5. Yakuniy javobni Payme formatida qaytarish
        return response()->json([
            'result' => $response,
            'error' => null,
            'id' => $id,
        ]);
    }


    // --- YORDAMCHI FUNKSIYALAR ---

    private function checkPerformTransaction($params)
    {
        $orderId = $params['account']['order_id'] ?? null;
        $amountInTiyin = $params['amount'] ?? 0;

        $contract = Contract::find($orderId);
        
        // Agar shartnoma topilmasa
        if (!$contract) {
            return $this->errorResponse(31, 'Shartnoma topilmadi'); // 31: Invalid account
        }

        // Kutilayotgan summa
        $expectedAmount = $contract->course_price;
        
        // Summani tiyinda tekshiramiz (bu 100% to'lov uchun)
        if ($expectedAmount * 100 !== $amountInTiyin) {
            return $this->errorResponse(31, 'Summa mos emas. Kutilgan summa: ' . $expectedAmount); 
        }
        
        // Agar allaqachon to'langan bo'lsa, xato beramiz
        if ($contract->is_paid) {
            return $this->errorResponse(31, 'Shartnoma allaqachon to\'langan'); 
        }

        return $this->successResponse([
            'allow' => true,
            'additional' => null,
        ]);
    }

    private function performTransaction($params, $telegramService)
    {
        $orderId = $params['account']['order_id'] ?? null;
        $transactionId = $params['id'] ?? null;
        
        $contract = Contract::find($orderId);

        if (!$contract) {
            return $this->errorResponse(31, 'Shartnoma topilmadi');
        }

        // Agar allaqachon to'langan bo'lsa (yana tekshiramiz)
        if ($contract->is_paid) {
            return $this->successResponse([
                'transaction' => $contract->payment_id,
                'state' => 2, // 2 = Tugallangan
                'perform_time' => $contract->updated_at->getPreciseTimestamp(3),
                'create_time' => $contract->created_at->getPreciseTimestamp(3),
            ]);
        }
        
        // --- ASOSIY AMAL: TUGALLASH ---
        
        // 1. Ma'lumotlarni yangilash
        $contract->is_paid = true;
        $contract->payment_id = $transactionId;
        $contract->payment_type = '100%'; // 100% deb saqlaymiz
        $contract->save();

        // 2. AVTOMATIK KOMMUNIKATSIYA (PDF generatsiya, Email, Telegram)
        $this->handlePaymentSuccess($contract, $telegramService);

        // 3. Payme'ga javob qaytarish
        return $this->successResponse([
            'transaction' => $transactionId,
            'state' => 2, // 2 = Tugallangan
            'perform_time' => now()->getPreciseTimestamp(3),
            'create_time' => $contract->created_at->getPreciseTimestamp(3),
        ]);
    }


    /**
     * Tўлов муваффақиятли бўлгандан сўнг автоматик амаллар
     */
    private function handlePaymentSuccess(Contract $contract, TelegramService $telegramService)
    {
        // 1. PDFni generatsiya qilish (agar mavjud bo'lmasa)
        $dashboardController = new ContractDashboardController();
        $dashboardController->generatePdf($contract);

        // 2. Mijozga Email yuborish
        try {
            Mail::to($contract->email)->send(new ContractMailable($contract));
        } catch (\Exception $e) {
            Log::error('Callback: Mijozga email yuborishda xato: ' . $e->getMessage());
        }

        // 3. Adminlarga Telegramga xabar yuborish
        $telegramMessage = "✅ YANGI TO'LOV TASDIQLANDI!\n\n"
                           . "Shartnoma raqami: <b>{$contract->contract_number}</b>\n"
                           . "Kurs: {$contract->course_name}\n"
                           . "To'langan summa: " . number_format($contract->course_price, 0, ' ', ' ') . " so'm (100%)\n"
                           . "Mijoz: {$contract->full_name}\n"
                           . "Email: {$contract->email}\n";

        $telegramService->sendMessage($telegramMessage);
        
        // 4. Guruhga PDFni ham yuborish (qo'shimcha)
        if ($contract->pdf_path) {
            $telegramService->sendDocument($contract->pdf_path, "PDF Hujjat: {$contract->contract_number}");
        }
    }


    // --- Xato va Muvaffaqiyat Javoblari ---
    
    private function errorResponse($code, $message)
    {
        return [
            'error' => [
                'code' => $code,
                'message' => $message,
            ]
        ];
    }
    
    private function successResponse($data)
    {
        return $data;
    }
}