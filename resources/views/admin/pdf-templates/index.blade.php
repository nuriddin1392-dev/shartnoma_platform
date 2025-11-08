@extends('layouts.admin')

@section('title', 'PDF Shablonlari')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">PDF Shablonlari (PDF Feeds)</h2>
            <a href="{{ route('admin.pdf-templates.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Yangi Shablon Qo'shish
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle" style="--bs-table-hover-bg: #f1f1f1;">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Shablon Nomi (Name)</th>
                        <th class="text-end">Harakatlar (Actions)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($templates as $template)
                        <tr>
                            <td>{{ $template->id }}</td>
                            <td><strong>{{ $template->template_name }}</strong></td>
                            <td class="text-end">
                                
                                <a href="{{ route('admin.pdf-templates.edit', $template->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil"></i> Tahrirlash
                                </a>
                                
                                <form action="{{ route('admin.pdf-templates.destroy', $template->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE') 
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Haqiqatdan ham ushbu shablonni o\'chirmoqchimisiz?')">
                                        <i class="bi bi-trash"></i> O'chirish
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center p-4">Hozircha hech qanday PDF shablonlari yaratilmagan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            {{ $templates->links() }}
        </div>

    </div>
</div>
@endsection