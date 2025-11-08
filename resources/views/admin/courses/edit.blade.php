@extends('layouts.admin')

@section('title', 'Kursni Tahrirlash')

@section('content')

<!-- Orqaga qaytish va Sarlavha -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Kursni Tahrirlash</h2>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kurslar Ro'yxatiga Qaytish
    </a>
</div>

<!-- Xatolik xabarlari (Validatsiya) -->
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Xatolik!</strong> Iltimos, barcha kerakli maydonlarni to'g'ri to'ldiring.
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">
        
        <form action="{{ route('admin.courses.update', $course->id) }}" method="POST">
            @csrf
            @method('PUT') <!-- Bu HTMLga formani 'UPDATE' so'rovi sifatida yuborishni aytadi -->

            <!-- Kurs Nomi -->
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="name" name="name" 
                       value="{{ old('name', $course->name) }}" placeholder="Kurs Nomi" required>
                <label for="name">Kurs Nomi</label>
            </div>
            
            <div class="row">
                <!-- Kurs Soati -->
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="number" class="form-control" id="hours" name="hours" 
                               value="{{ old('hours', $course->hours) }}" placeholder="Kurs Soati (Raqamda)" required>
                        <label for="hours">Kurs Soati (Raqamda)</label>
                    </div>
                </div>

                <!-- Kurs Narxi -->
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="number" class="form-control" id="price" name="price" 
                               value="{{ old('price', $course->price) }}" placeholder="Narxi (So'mda, raqamda)" required>
                        <label for="price">Narxi (So'mda, raqamda)</label>
                    </div>
                </div>
            </div>

            <!-- PDF SHABLONINI BIRIKTIRISH -->
            <div class="form-floating mb-3">
                <select class="form-select" id="pdf_template_id" name="pdf_template_id" required>
                    <option value="" disabled>Iltimos, PDF shablonni tanlang...</option>
                    
                    @foreach ($templates as $template)
                        <option value="{{ $template->id }}" 
                                {{-- Agar bu shablon kursga bog'langan bo'lsa, uni 'selected' qilamiz --}}
                                @if(old('pdf_template_id', $course->pdf_template_id) == $template->id) selected @endif
                        >
                            {{ $template->template_name }} (ID: {{ $template->id }})
                        </option>
                    @endforeach
                </select>
                <label for="pdf_template_id">PDF Shabloni</label>
            </div>
            <div class="form-text" style="margin-top: -10px; margin-bottom: 15px; margin-left: 5px;">
                Bu kurs uchun qaysi shartnoma shabloni generatsiya qilinishi kerak?
            </div>
            
            <!-- Saqlash tugmasi -->
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary btn-lg px-5">O'zgarishlarni Saqlash</button>
            </div>
        </form>

    </div>
</div>
@endsection