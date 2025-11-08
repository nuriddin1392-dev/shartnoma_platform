<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Course;
use App\Models\PdfTemplate;
use App\Models\Setting;
use App\Mail\ContractEmail; // Pochtaga yuborish uchun
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\ContractMailable; // O'rnatilgan Mailable klassi uchun

class ContractDashboardController extends Controller
{
    /**
     * Barcha shartnomalar ro'yxatini (admin panel) ko'rsatadi.
     */
    public function index()
    {
        // Grafik uchun ma'lumotlarni tayyorlash
        $chartData = [];
        $chartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->format('M d');
            $chartData[] = Contract::whereDate('created_at', $date)->count();
        }

        $contracts = Contract::latest()->paginate(15); 

        return view('admin.contracts.index', compact('contracts', 'chartData', 'chartLabels'));
    }

    /**
     * Bitta shartnomaning to'liq ma'lumotlarini ko'rsatadi.
     */
    public function show(Contract $contract)
    {
        return view('admin.contracts.show', compact('contract'));
    }

    /**
     * Shartnomani tahrirlash sahifasini ochadi.
     */
    public function edit(Contract $contract)
    {
        $courses = Course::all();
        $templates = PdfTemplate::all(); // PDF shablonlarini ham tahrirlash uchun olamiz
        return view('admin.contracts.edit', compact('contract', 'courses', 'templates'));
    }

    /**
     * Shartnomani ma'lumotlar bazasida yangilaydi.
     */
    public function update(Request $request, Contract $contract)
    {
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => ['required', 'regex:/^\+998\d{9}$/'],
            'passport_details' => ['required', 'string', 'regex:/^[A-Z]{2}\d{7}$/i'],
            'jshshir' => 'required|string|digits:14',
            'address' => 'required|string',
            'course_id' => 'required|integer|exists:courses,id',
        ]);

        $selectedCourse = Course::find($validatedData['course_id']);

        $contract->update([
            'full_name' => $validatedData['full_name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'passport_details' => $validatedData['passport_details'],
            'jshshir' => $validatedData['jshshir'],
            'address' => $validatedData['address'],
            'course_id' => $selectedCourse->id,
            'course_name' => $selectedCourse->name,
            'course_price' => $selectedCourse->price,
        ]);

        return redirect()->route('admin.contracts.show', $contract->id)->with('success', 'Shartnoma ma\'lumotlari muvaffaqiyatli yangilandi.');
    }

    /**
     * Shartnoma to'lov holatini (statusini) yangilaydi.
     */
    public function updateStatus(Request $request, Contract $contract)
    {
        // 0=Kutilmoqda, 1=To'langan, 2=Rad etilgan
        $validated = $request->validate([
            'status' => 'required|integer|in:0,1,2',
        ]);

        $newStatus = $validated['status'];
        $isPaid = ($newStatus == 1) ? true : false; // 1 bo'lsa To'langan, qolganida false

        $contract->update([
            'status' => $newStatus,
            'is_paid' => $isPaid,
        ]);

        if ($newStatus == 1) {
            $statusName = "To'langan";
        } elseif ($newStatus == 2) {
            $statusName = "Rad etilgan";
        } else {
            $statusName = "Kutilmoqda";
        }

        return redirect()->back()->with('success', "Shartnoma statusi muvaffaqiyatli \"$statusName\" ga o'zgartirildi!");
    }


    /**
     * Kirill/Lotin harflaridagi buzilishlarni tuzatish funksiyasi.
     */
    private function fixUzbekChars(string $text): string
    {
        // Xato apostroflarni standartlash
        $text = str_replace(
            ["\u{02BB}", "ʻ", "\u{02BC}", "ʼ", "’", "‘", "´", "`"],
            "'",
            $text
        );

        // O' va G' belgilari uchun ham xavfsiz bo'lishi uchun
        $text = str_replace(["O'", "G'", "o'", "g'"], ["Oʼ", "Gʼ", "oʼ", "gʼ"], $text);

        return $text;
    }


    /**
     * PDF Hujjatni Generatsiya Qiladi (Shrift muammosi TUZATILDI)
     */
    public function generatePdf(Contract $contract)
    {
        $course = $contract->course;
        if (!$course) {
            return redirect()->back()->with('error', 'Xatolik: Shartnoma hech qaysi kursga bog\'lanmagan.');
        }

        $template = $course->pdfTemplate; 
        if (!$template) {
            return redirect()->back()->with('error', 'Xatolik: Bu kurs uchun hech qanday PDF shablon biriktirilmagan.');
        }

        // 1. Shriftlar uchun to'g'ri nomni olamiz
        $fontFamily = $template->font_family ?? 'DejaVu Sans';
        // HTMLda TimesNewRoman o'rniga to'liq nom ishlatilishi kerak.
        $cssFontName = ($fontFamily == 'TimesNewRoman') ? 'Times New Roman' : $fontFamily;
        
        // 2. Shortkodlarni haqiqiy ma'lumotlar bilan almashtirish (avval Kirillcha buzulmasligi uchun)
        $body = $template->body_content;
        
        // --- Xatolikni keltirib chiqaruvchi apostroflarni tozalash ---
        $contractData = $contract->toArray();
        foreach ($contractData as $key => $value) {
             if (is_string($value)) {
                $contractData[$key] = $this->fixUzbekChars($value);
             }
        }

        // 3. Shortkodlarni toza ma'lumot bilan almashtiramiz
        $body = str_replace('[full_name]', $contractData['full_name'], $body);
        $body = str_replace('[contract_number]', $contract->contract_number, $body);
        $body = str_replace('[course_name]', $contract->course_name, $body);
        $body = str_replace('[course_price]', number_format($contract->course_price, 0, '.', ' '), $body);
        $body = str_replace('[passport_details]', $contractData['passport_details'], $body);
        $body = str_replace('[jshshir]', $contractData['jshshir'], $body);
        $body = str_replace('[phone]', $contractData['phone'], $body);
        $body = str_replace('[email]', $contractData['email'], $body);
        $body = str_replace('[address]', $contractData['address'], $body);
        $body = str_replace('[current_date_dmy]', Carbon::now()->format('d.m.Y'), $body);
        $body = str_replace('[current_year]', Carbon::now()->format('Y'), $body);
        $body = str_replace('/images/', public_path('images') . '/', $body);

        // 4. PDF'ni yaratamiz (KIRILL XATOSI TUZATILGAN)
        $html = '<!DOCTYPE html><html lang="uz"><head><meta charset="UTF-8">';
        $html .= '<style>
            body { 
                font-family: "' . $cssFontName . '", sans-serif; 
                font-size: ' . ($template->font_size ?? 12) . 'pt; 
                color: ' . ($template->font_color ?? '#000') . '; 
            }
            h1, h2, h3, h4, h5, h6 { 
                color: ' . ($template->heading_color ?? '#000') . '; 
            }
           
            @font-face {
            font-family: "Times New Roman";
            src: url("file://'.storage_path('app/public/fonts/times.ttf').'") format("truetype");
            }
            @font-face {
            font-family: "Times New Roman";
             font-weight: bold;
            src: url("file://'.storage_path('app/public/fonts/timesbd.ttf').'") format("truetype");
            }

        </style></head><body>';
        $html .= $body;
        $html .= '</body></html>';

        $pdf = Pdf::loadHTML($html);
        
        $pdf->setPaper($template->paper_size ?? 'A4', $template->orientation ?? 'portrait');
        
        // 5. PDF'ni serverga saqlaymiz
        $filePath = 'contracts/' . $this->fixFileName($template->file_name_format, $contract, $contractData) . '.pdf';
        Storage::disk('public')->put($filePath, $pdf->output());

        // 6. Shartnoma ma'lumotlar bazasini yangilaymiz
        $contract->update(['pdf_path' => $filePath]);

        return redirect()->back()->with('success', 'PDF muvaffaqiyatli yaratildi va saqlandi.');
    }
    
    /**
     * Fayl nomini generatsiya qilish uchun yordamchi funksiya.
     */
    private function fixFileName(string $format, Contract $contract, array $contractData): string
    {
        $filename = $format;
        $filename = str_replace('[full_name]', $contractData['full_name'], $filename);
        $filename = str_replace('[contract_number]', $contract->contract_number, $filename);
        $filename = str_replace('[course_name]', $contract->course_name, $filename);
        $filename = str_replace('[current_date_dmy]', Carbon::now()->format('d-m-Y'), $filename);
        $filename = str_replace('[current_year]', Carbon::now()->format('Y'), $filename);
        
        // Noto'g'ri belgilarni almashtiramiz
        $filename = preg_replace('/[\\\\\\/\\:\\*\\?\\"\\<\\>\\|]+/', '_', $filename); 
        
        return $filename;
    }


    /**
     * PDF'ni Pochtaga Yuborish
     */
    public function resendEmail(Contract $contract)
    {
        if (!$contract->pdf_path || !Storage::disk('public')->exists($contract->pdf_path)) {
            return redirect()->back()->with('error', 'Pochtaga yuborish uchun avval PDF generatsiya qilinishi kerak.');
        }

        try {
            Mail::to($contract->email)->send(new ContractMailable($contract));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Pochtani yuborishda xatolik: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Shartnoma ' . $contract->email . ' pochtasiga muvaffaqiyatli yuborildi.');
    }

    /**
     * PDF'ni Telegramga Yuborish
     */
    public function resendTelegram(Contract $contract)
    {
        if (!$contract->pdf_path || !Storage::disk('public')->exists($contract->pdf_path)) {
            return redirect()->back()->with('error', 'Telegramga yuborish uchun avval PDF generatsiya qilinishi kerak.');
        }

        $settings = Setting::getSettings();
        $token = $settings->telegram_bot_token;
        $chatId = $settings->telegram_chat_id;

        if (empty($token) || empty($chatId)) {
            return redirect()->back()->with('error', 'Telegram sozlamalari (Token yoki Chat ID) kiritilmagan.');
        }
        
        $telegramApiUrl = "https://api.telegram.org/bot{$token}/sendDocument";

        $caption = "Yangi shartnoma (qayta yuborildi)\n\n"
                    . "Shartnoma raqami: " . $contract->contract_number . "\n"
                    . "F.I.Sh.: " . $contract->full_name . "\n"
                    . "Telefon: " . $contract->phone . "\n"
                    . "Kurs: " . $contract->course_name . "\n"
                    . "Narxi: " . number_format($contract->course_price, 0, '.', ' ') . " so'm";

        $filePath = Storage::disk('public')->path($contract->pdf_path);

        try {
            $response = Http::attach(
                'document', file_get_contents($filePath), basename($filePath)
            )->post($telegramApiUrl, [
                'chat_id' => $chatId,
                'caption' => $caption,
                'parse_mode' => 'HTML'
            ]);

            if (!$response->successful() || !$response->json()['ok']) {
                throw new \Exception('Telegram API xatosi: ' . $response->json()['description'] ?? 'Noma\'lum xato');
            }

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Telegramga yuborishda xatolik: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Shartnoma Telegramga muvaffaqiyatli yuborildi.');
    }
}