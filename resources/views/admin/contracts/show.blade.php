@extends('layouts.admin')

@section('title', "Shartnoma #" . $contract->contract_number)

@section('content')

<!-- Orqaga qaytish linki -->

<div class="mb-3 d-flex justify-content-between align-items-center">
<a href="{{ route('admin.contracts.index') }}" class="text-decoration-none">
<i class="bi bi-arrow-left"></i> Barcha Shartnomalarga Qaytish
</a>
<span class="text-muted">ID: #{{ $contract->id }}</span>
</div>

<h2 class="mb-4">Shartnoma #{{ $contract->contract_number }}</h2>

<!-- Muvaffaqiyat xabarlari (masalan, Tahrirlashdan keyin) -->

@if (session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<!-- Xatolik xabarlari (masalan, PDF generatsiya qilinmasa) -->

@if (session('error'))
<div class="alert alert-danger">
{{ session('error') }}
</div>
@endif

<div class="row">
<!-- CHAP TOMON (MA'LUMOTLAR) -->
<div class="col-lg-8">
<div class="details-card shadow-sm border-0" style="background-color: #fff; border-radius: var(--bs-border-radius); margin-bottom: 1.5rem;">
<div class="details-card-header" style="padding: 1rem 1.5rem; border-bottom: 1px solid #dee2e6; background-color: #f8f9fa;">
<h5 class="mb-0">Forma Ma'lumotlari (Form Entry Data)</h5>
</div>
<div class="details-card-body" style="padding: 1.5rem;">
<!-- ... barcha ma'lumotlar (bu qism o'zgarmadi) ... -->
<div class="row">
<div class="col-md-6">
<span class="data-label" style="font-size: 0.85rem; color: #6c757d; margin-bottom: 0.25rem; display: block;">F.I.Sh.</span>
<p class="data-value" style="font-size: 1rem; font-weight: 500; color: #212529; margin-bottom: 1.25rem; word-wrap: break-word;">{{ $contract->full_name }}</p>
</div>
<div class="col-md-6">
<span class="data-label" style="font-size: 0.85rem; color: #6c757d; margin-bottom: 0.25rem; display: block;">Elektron pochta (shartnoma olish uchun)</span>
<p class="data-value" style="font-size: 1rem; font-weight: 500; color: #212529; margin-bottom: 1.25rem; word-wrap: break-word;">{{ $contract->email }}</p>
</div>
<div class="col-md-6">
<span class="data-label" style="font-size: 0.85rem; color: #6c757d; margin-bottom: 0.25rem; display: block;">Telefon raqamingiz</span>
<p class="data-value" style="font-size: 1rem; font-weight: 500; color: #212529; margin-bottom: 1.25rem; word-wrap: break-word;">{{ $contract->phone }}</p>
</div>
<div class="col-md-6">
<span class="data-label" style="font-size: 0.85rem; color: #6c757d; margin-bottom: 0.25rem; display: block;">Pasport Seriyasi va raqami</span>
<p class="data-value" style="font-size: 1rem; font-weight: 500; color: #212529; margin-bottom: 1.25rem; word-wrap: break-word;">{{ $contract->passport_details }}</p>
</div>
<div class="col-md-12">
<span class="data-label" style="font-size: 0.85rem; color: #6c757d; margin-bottom: 0.25rem; display: block;">Doimiy yashash manzilingiz (pasportdagi)</span>
<p class="data-value" style="font-size: 1rem; font-weight: 500; color: #212529; margin-bottom: 1.25rem; word-wrap: break-word;">{{ $contract->address }}</p>
</div>
<div class="col-md-6">
<span class="data-label" style="font-size: 0.85rem; color: #6c757d; margin-bottom: 0.25rem; display: block;">JSHSHIR</span>
<p class="data-value" style="font-size: 1rem; font-weight: 500; color: #212529; margin-bottom: 1.25rem; word-wrap: break-word;">{{ $contract->jshshir }}</p>
</div>
<div class="col-md-6">
<span class="data-label" style="font-size: 0.85rem; color: #6c757d; margin-bottom: 0.25rem; display: block;">Kurs yo'nalishi</span>
<p class="data-value" style="font-size: 1rem; font-weight: 500; color: #212529; margin-bottom: 1.25rem; word-wrap: break-word;">{{ $contract->course_name }}</p>
</div>
</div>
</div>
</div>
</div>

<!-- O'NG TOMON (ADMIN MA'LUMOTLARI) -->
<div class="col-lg-4">
    
    <div class="details-card shadow-sm border-0" style="background-color: #fff; border-radius: var(--bs-border-radius); margin-bottom: 1.5rem;">
        <div class="details-card-header" style="padding: 1rem 1.5rem; border-bottom: 1px solid #dee2e6; background-color: #f8f9fa;">
            <h5 class="mb-0">Ariza Ma'lumotlari (Submission Info)</h5>
        </div>
        <div class="details-card-body" style="padding: 1.5rem;">
            <span class="data-label" style="font-size: 0.85rem; color: #6c757d; margin-bottom: 0.25rem; display: block;">Shartnoma Raqami (Submission ID):</span>
            <p class="data-value" style="font-size: 1rem; font-weight: 500; color: #212529; margin-bottom: 1.25rem; word-wrap: break-word;">{{ $contract->contract_number }}</p>

            <!-- STATUS YANGI `status` USTUNIDAN O'QILADI -->
            <span class="data-label" style="font-size: 0.85rem; color: #6c757d; margin-bottom: 0.25rem; display: block;">Status:</span>
            <p class="data-value" style="font-size: 1rem; font-weight: 500; color: #212529; margin-bottom: 1.25rem; word-wrap: break-word;">
                @if ($contract->status == 1)
                    <span class="badge" style="background-color: #198754 !important;">To'langan</span>
                @elseif ($contract->status == 2)
                    <span class="badge" style="background-color: #dc3545 !important;">Rad etilgan</span>
                @else
                    <span class="badge text-dark" style="background-color: #ffc107 !important;">Kutilmoqda</span>
                @endif
            </p>
            
            <span class="data-label" style="font-size: 0.85rem; color: #6c757d; margin-bottom: 0.25rem; display: block;">Ariza Yuborilgan Sana (Submitted On):</span>
            <p class="data-value" style="font-size: 1rem; font-weight: 500; color: #212529; margin-bottom: 1.25rem; word-wrap: break-word;">{{ $contract->created_at->format('Y-m-d H:i:s') }}</p>

            <!-- Harakat Tugmalari -->
            <div class="d-grid gap-2">
                <a href="{{ route('admin.contracts.edit', $contract->id) }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-pencil"></i> Tahrirlash (Edit)
                </a>
                
                <!-- ===== STATUSNI O'ZGARTIRISH (XATOLIK TUZATILDI) ===== -->
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Statusni o'zgartirish...
                    </button>
                    <ul class="dropdown-menu w-100">
                        <!-- To'langan deb belgilash (status = 1) -->
                        <li>
                            <form action="{{ route('admin.contracts.update-status', $contract->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="1">
                                <!-- XATO TO'G'IRLANDI: type_submit -> type="submit" -->
                                <button type="submit" class="dropdown-item @if($contract->status == 1) active @endif">To'langan deb belgilash</button>
                            </form>
                        </li>
                        <!-- Kutilmoqda deb belgilash (status = 0) -->
                        <li>
                            <form action="{{ route('admin.contracts.update-status', $contract->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="0">
                                <!-- XATO TO'G'IRLANDI: type_submit -> type="submit" -->
                                <button type="submit" class="dropdown-item @if($contract->status == 0) active @endif">Kutilmoqda deb belgilash</button>
                            </form>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <!-- Rad etish (status = 2) -->
                        <li>
                            <form action="{{ route('admin.contracts.update-status', $contract->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="2">
                                <!-- XATO TO'G'IRLANDI: type_submit -> type="submit" -->
                                <button type="submit" class="dropdown-item text-danger @if($contract->status == 2) active @endif">Rad etish</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- ... PDF va Qayta Yuborish qismlari (bular o'zgarmadi) ... -->
    
    <div class="details-card shadow-sm border-0" style="background-color: #fff; border-radius: var(--bs-border-radius); margin-bottom: 1.5rem;">
        <div class="details-card-header" style="padding: 1rem 1.5rem; border-bottom: 1px solid #dee2e6; background-color: #f8f9fa;">
            <h5 class="mb-0">PDF Hujjatni Boshqarish</h5>
        </div>
        <div class="details-card-body" style="padding: 1.5rem;">
            
            @if ($contract->pdf_path && Storage::disk('public')->exists($contract->pdf_path))
                <a href="{{ Storage::url($contract->pdf_path) }}" target="_blank" class="btn btn-sm btn-success w-100 mb-2">
                    <i class="bi bi-download"></i> PDF Yuklab Olish (Tayyor)
                </a>
                <form action="{{ route('admin.contracts.generate-pdf', $contract->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-warning w-100 mb-2">
                        <i class="bi bi-arrow-clockwise"></i> PDFni Qayta Yaratish
                    </button>
                </form>
            @else
                <form action="{{ route('admin.contracts.generate-pdf', $contract->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-primary w-100 mb-2">
                        <i class="bi bi-file-earmark-pdf"></i> PDF Generatsiya Qilish
                    </button>
                </form>
                @if(session('error'))
                    <div class="alert alert-danger mt-2 small p-2">{{ session('error') }}</div>
                @endif
            @endif
        </div>
    </div>

    <div class="details-card shadow-sm border-0" style="background-color: #fff; border-radius: var(--bs-border-radius); margin-bottom: 1.5rem;">
        <div class="details-card-header" style="padding: 1rem 1.5rem; border-bottom: 1px solid #dee2e6; background-color: #f8f9fa;">
            <h5 class="mb-0">Qayta Yuborish</h5>
        </div>
        <div class="details-card-body" style="padding: 1.5rem;">
            <p class="text-muted small">Mijoz shartnomani olmagan bo'lsa, qayta yuborish (PDF avval generatsiya qilingan bo'lishi shart).</p>
            <div class="d-grid gap-2">
                
                <form action="{{ route('admin.contracts.resend-email', $contract->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary w-100" 
                            @if(!$contract->pdf_path) disabled @endif>
                        <i class="bi bi-envelope"></i> Pochtaga Qayta Yuborish
                    </button>
                </form>
                
                <form action="{{ route('admin.contracts.resend-telegram', $contract->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-info w-100"
                            @if(!$contract->pdf_path) disabled @endif>
                        <i class="bi bi-telegram"></i> Telegramga Qayta Yuborish
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>


</div>
@endsection
