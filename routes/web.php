<?php

use Illuminate\Support\Facades\Route;
use App\Models\Course;
use Illuminate\Http\Request; // To'lov holati sahifasi uchun

/*
|--------------------------------------------------------------------------
| Controller'larni Import Qilish
|--------------------------------------------------------------------------
*/

// FOYDALANUVCHI (PUBLIC) CONTROLLERLARI
use App\Http\Controllers\ContractController; 

// ADMIN CONTROLLERLARI
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ContractDashboardController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\PdfTemplateController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\ContractSubmitController;


/*
|--------------------------------------------------------------------------
| 1-QISM: FOYDALANUVCHI TOMONI (PUBLIC)
| Bu sahifalar uchun login kerak emas.
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $courses = Course::all();
    return view('form', compact('courses'));
})->name('home');

Route::post('/submit-contract', [ContractSubmitController::class, 'submit'])->name('contract.submit');

Route::get('/offer', function () { 
    return view('offer');
})->name('offer');

Route::get('/privacy', function () { 
    return view('privacy');
})->name('privacy');

// ===== TO'LOV NATIJASI (PAYME SOZLAMALARIGA MOS) =====
// Payme "Return URL" (`.../cart/`) manzilini shu yerda ushlaymiz
Route::get('/cart', function (Request $request) {
    
    // URL'dagi ?payme_success=1 yoki ?payme_success=0 parametrini tekshiramiz
    $status = $request->query('payme_success') == '1' ? 'success' : 'failure';

    // ContractController'da sessiyaga saqlagan ma'lumotlarni olamiz
    $contractNumber = session('last_contract_number', 'N/A');
    $email = session('last_contract_email', 'pochtangiz');

    // 'payment-status' shablonini ko'rsatamiz
    return view('payment-status', [
        'status' => $status,
        'contractNumber' => $contractNumber,
        'email' => $email
    ]);
})->name('payment.status');


/*
|--------------------------------------------------------------------------
| 2-QISM: ADMIN PANEL (HIMOYALANGAN)
| Bu sahifalarga faqat tizimga kirgan adminlar kira oladi.
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // --- Admin Yo'naltirishlari ---
    // Logindan keyin kiriladigan asosiy marshrut
    Route::get('/dashboard', function () {
        return redirect()->route('admin.contracts.index'); // To'g'ri "Shartnomalar"ga yuborish
    })->name('dashboard');
    
    // Agar kimdir shunchaki /admin deb kirsa, uni ham dashboard'ga yuborish
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    // --- Sozlamalar ---
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingsController::class, 'update'])->name('settings.update'); // Biz buni 'update'ga o'zgartirdik

    // --- Shartnomalar Ro'yxati ---
    Route::get('contracts', [ContractDashboardController::class, 'index'])->name('contracts.index');
    Route::get('contracts/{contract}', [ContractDashboardController::class, 'show'])->name('contracts.show');
    Route::get('contracts/{contract}/edit', [ContractDashboardController::class, 'edit'])->name('contracts.edit');
    Route::put('contracts/{contract}', [ContractDashboardController::class, 'update'])->name('contracts.update');
    Route::post('contracts/generate-pdf/{contract}', [ContractDashboardController::class, 'generatePdf'])->name('contracts.generate-pdf');
    Route::post('contracts/resend-email/{contract}', [ContractDashboardController::class, 'resendEmail'])->name('contracts.resend-email');
    Route::post('contracts/resend-telegram/{contract}', [ContractDashboardController::class, 'resendTelegram'])->name('contracts.resend-telegram');
    
    // Statusni yangilash uchun yangi marshrut
    Route::post('contracts/update-status/{contract}', [ContractDashboardController::class, 'updateStatus'])->name('contracts.update-status');

    // --- Kurslarni Boshqarish (CRUD) ---
    Route::resource('courses', CourseController::class);
    
    // --- PDF Shablonlari (CRUD) ---
    Route::resource('pdf-templates', PdfTemplateController::class);

    // --- Adminlarni Boshqarish (CRUD) ---
    Route::resource('users', AdminUserController::class);
});


/*
|--------------------------------------------------------------------------
| 3-QISM: AVTORIZATSIYA (LOGIN/LOGOUT TIZIMI)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';