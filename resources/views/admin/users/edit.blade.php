@extends('layouts.admin')

@section('title', 'Adminni Tahrirlash')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">
        <h2 class="mb-4">Adminni Tahrirlash: {{ $user->name }}</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                Iltimos, barcha maydonlarni to'g'ri to'ldiring:
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="name" name="name" placeholder="Login (Ism)" value="{{ old('name', $user->name) }}" required>
                        <label for="name">Login (Ism)</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="email" name="email" placeholder="Admin Pochtasi (Email)" value="{{ old('email', $user->email) }}" required>
                        <label for="email">Admin Pochtasi (Email)</label>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            <p class="text-muted">Parolni o'zgartirishni istamasangiz, quyidagi maydonlarni bo'sh qoldiring.</p>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Yangi parol">
                        <label for="password">Yangi parol</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Yangi parolni tasdiqlang">
                        <label for="password_confirmation">Yangi parolni tasdiqlang</label>
                    </div>
                </div>
            </div>
            
            <div class="text-end mt-4">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-lg px-5 me-2">Bekor qilish</a>
                <button type="submit" class="btn btn-primary btn-lg px-5">Yangilash</button>
            </div>
        </form>

    </div>
</div>
@endsection