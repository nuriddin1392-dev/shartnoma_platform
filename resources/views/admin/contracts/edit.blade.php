@extends('layouts.admin')

@section('title', "Tahrirlash: #" . $contract->contract_number)

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Shartnomani Tahrirlash: #{{ $contract->contract_number }}</h2>
    <a href="{{ route('admin.contracts.show', $contract->id) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Orqaga
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Xatolik!</strong> Iltimos, barcha kerakli maydonlarni to'g'ri to'ldiring.
            </div>
        @endif

        <form action="{{ route('admin.contracts.update', $contract->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="form-floating mb-3">
                <input type="text" class="form-control" id="full_name" name="full_name" 
                       value="{{ old('full_name', $contract->full_name) }}" placeholder="F.I.Sh." required>
                <label for="full_name">F.I.Sh.</label>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="email" id="email" name="email" class="form-control" 
                               value="{{ old('email', $contract->email) }}" placeholder="Elektron pochta" required>
                        <label for="email">Elektron pochta</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="tel" id="phone" name="phone" class="form-control" 
                               value="{{ old('phone', $contract->phone) }}" placeholder="Telefon raqamingiz" required maxlength="13">
                        <label for="phone">Telefon raqamingiz</label>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="text" id="passport_details" name="passport_details" class="form-control" 
                               value="{{ old('passport_details', $contract->passport_details) }}" placeholder="Pasport Seriyasi va raqami" required maxlength="9">
                        <label for="passport_details">Pasport Seriyasi va raqami</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="text" id="jshshir" name="jshshir" class="form-control" 
                               value="{{ old('jshshir', $contract->jshshir) }}" placeholder="JSHSHIR" required maxlength="14">
                        <label for="jshshir">JSHSHIR</label>
                    </div>
                </div>
            </div>

            <div class="form-floating mb-3">
                <input type="text" id="address" name="address" class="form-control" 
                       value="{{ old('address', $contract->address) }}" placeholder="Doimiy yashash manzilingiz" required>
                <label for="address">Doimiy yashash manzilingiz</label>
            </div>

            <div class="form-floating mb-3">
                <select id="course_id" name="course_id" class="form-select" required>
                    <option value="" disabled>- Tanlash -</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" 
                                @if(old('course_id', $contract->course_id) == $course->id) selected @endif>
                            {{ $course->name }} ({{ number_format($course->price, 0, '.', ' ') }} so'm)
                        </option>
                    @endforeach
                </select>
                <label for="course_id">Kurs yo'nalishi</label>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary btn-lg px-5">O'zgarishlarni Saqlash</button>
            </div>
        </form>

    </div>
</div>
@endsection