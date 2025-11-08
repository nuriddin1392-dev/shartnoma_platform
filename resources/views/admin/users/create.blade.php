@extends('layouts.admin')

@section('title', 'Yangi Admin Qo\'shish')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">
        <h2 class="mb-4">Yangi Admin Qo'shish</h2>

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
        
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="name" name="name" placeholder="Login (Ism)" value="{{ old('name') }}" required>
                        <label for="name">Login (Ism)</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="email" name="email" placeholder="Admin Pochtasi (Email)" value="{{ old('email') }}" required>
                        <label for="email">Admin Pochtasi (Email)</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Parol" required>
                        <label for="password">Parol</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Parolni tasdiqlang" required>
                        <label for="password_confirmation">Parolni tasdiqlang</label>
                    </div>
                </div>
            </div>
            
            <div class="text-end mt-4">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-lg px-5 me-2">Bekor qilish</a>
                <button type="submit" class="btn btn-primary btn-lg px-5">Saqlash</button>
            </div>
        </form>

    </div>
</div>
@endsection