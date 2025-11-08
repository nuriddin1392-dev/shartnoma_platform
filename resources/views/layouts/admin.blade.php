<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Boshqaruv Paneli')</title>
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bs-border-radius: 15px;
            --bs-border-radius-sm: 10px;
            --bs-border-radius-lg: 20px;
        }
        .form-floating > label {
            font-size: 0.9rem;
        }
        /* "Chiqish" tugmasi uchun (formani linkga o'xshatish) */
        .logout-link {
            background: none;
            border: none;
            padding: 0;
            color: var(--bs-nav-link-color, #0d6efd);
            cursor: pointer;
        }
        .logout-link:hover {
            color: var(--bs-nav-link-hover-color, #0a58ca);
        }
    </style>
</head>
<body style="background-color: #f8f9fa;">

    <div class="container-fluid mt-5 mb-5" style="max-width: 1600px;">
        
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.contracts.*') ? 'active' : '' }}" 
                   href="{{ route('admin.contracts.index') }}">Shartnomalar Ro'yxati</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.courses.*') ? 'active' : '' }}" 
                   href="{{ route('admin.courses.index') }}">Kurslar</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.pdf-templates.*') ? 'active' : '' }}" 
                   href="{{ route('admin.pdf-templates.index') }}">PDF Shablonlari</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.settings.*') ? 'active' : '' }}" 
                   href="{{ route('admin.settings.index') }}">Sozlamalar</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.users.*') ? 'active' : '' }}" 
                   href="{{ route('admin.users.index') }}">Admin foydalanuvchilar</a>
            </li>

            <li class="nav-item ms-auto">
                <form method="POST" action="{{ route('logout') }}" class="d-flex">
                    @csrf
                    <button type="submit" class="nav-link logout-link">
                        ({{ Auth::user()->name }}) Chiqish
                    </button>
                </form>
            </li>
        </ul>

        <main>
            @yield('content')
        </main>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>