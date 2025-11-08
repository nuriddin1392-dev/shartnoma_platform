<?php

namespace App\Http\Controllers;

use App\Models\Contract; // Bazaga yozish uchun
use App\Models\Setting; // Payme sozlamalarini olish uchun
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule; // Validatsiya uchun
use App\Models\Course; // Kurs ma'lumotlarini olish uchun
use Illuminate\Support\Str; // Fayl nomini to'g'rilash uchun

class ContractController extends Controller
{
    public function store(Request $request)
    {
        // Payme sozlamalarini bazadan olamiz
        $settings = Setting::getSettings();
        if (empty($settings->payme_merchant_id) || empty($settings->payme_checkout_url)) {
            return response()->json([
                'success' => false,
                'message' => 'Tizimda Payme sozlamalari kiritilmagan. Iltimos, administratorga murojaat qiling.',
                'errors' => ['system' => ['Payme sozlamalari noto\'g\'ri.']]
            ], 500);
        }

        // Kurslar ro'yxatini bazadan olamiz (Validatsiya uchun)
        $courseIds = Course::pluck('id')->toArray();

        // --- 1. VALIDATION (Tekshiruv) ---
        $validator = Validator::make($request->all(), [
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => ['required', 'regex:/^\+998\d{9}$/'],
            'passport' => ['required', 'string', 'regex:/^[A-Z]{2}\d{7}$/i'],
            'jshshir' => 'required|string|digits:14',
            'address' => 'required|string',
            'course_id' => ['required', 'integer', Rule::in($courseIds)], 
            'agreement' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Kiritilgan ma\'lumotlarda xatolik bor.',
                'errors' => $validator->errors()
            ], 422); 
        }

        $validatedData = $validator->validated();

        // --- 2. MA'LUMOTLARNI TAYYORLASH VA BAZAGA YOZISH ---
        $selectedCourse = Course::find($validatedData['course_id']);
        $lastId = Contract::max('id') ?? 0;
        $nextId = $lastId + 1;
        $contractNumber = 'QT' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
        $fullName = $validatedData['last_name'] . ' ' . $validatedData['first_name'] . ' ' . $validatedData['father_name'];
        
        try {
            $contract = Contract::create([
                'contract_number' => $contractNumber,
                'full_name' => $fullName,
                'passport_details' => $validatedData['passport'],
                'jshshir' => $validatedData['jshshir'],
                'phone' => $validatedData['phone'],
                'email' => $validatedData['email'],
                'address' => $validatedData['address'],
                'course_id' => $selectedCourse->id, 
                'course_name' => $selectedCourse->name, 
                'course_price' => $selectedCourse->price, 
                'is_paid' => false,
            ]);

            // ===== TO'G'IRLASH: MA'LUMOTLARNI SESSIYAGA SAQLASH =====
            // Bu ma'lumotlar to'lovdan keyingi sahifada (`/cart`) kerak bo'ladi
            session(['last_contract_number' => $contract->contract_number]);
            session(['last_contract_email' => $contract->email]);
            // ===== / TO'G'IRLASH TUGADI =====

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ma\'lumotlar bazasiga yozishda xatolik yuz berdi: ' . $e->getMessage()
            ], 500);
        }

        // --- 3. PAYME LINKINI GENERATSIYA QILISH (ASOSIY MANTIQA) ---

        // Payme shart: summani tiyinda berish (so'm * 100)
        $amountInTiyin = $selectedCourse->price * 100;
        $orderId = $contract->id; // Bizning bazadagi unikal ID

        // Payme talab qiladigan maxsus 'm' (data) massivini yaratamiz
        $paymeData = [
            'm' => $settings->payme_merchant_id, // Merchant ID
            'ac.order_id' => $orderId,           // Bizning bazadagi ID
            'a' => $amountInTiyin,               // To'lov summasi (tiyinda)
            'c' => $settings->payme_return_url,  // To'lovdan keyin qaytish manzili
            'l' => 'uz',                         // Til
            'cn' => $contract->full_name,        // Mijoz nomi
            'cr' => $contractNumber,             // Qo'shimcha ma'lumot (Shartnoma raqami)
        ];
        
        // Linkni yaratish: Checkout URL + Base64 shifrlangan ma'lumot
        $queryString = http_build_query($paymeData);
        $base64Encoded = base64_encode($queryString);
        
        $paymentUrl = $settings->payme_checkout_url . '/' . $base64Encoded;

        // --- 4. JAVOB QAYTARISH ---
        
        return response()->json([
            'success' => true,
            'message' => 'Ma\'lumotlar muvaffaqiyatli saqlandi. To\'lov sahifasiga yo\'naltirilmoqda...',
            'payment_url' => $paymentUrl // Haqiqiy Payme linki
        ]);
    }
}