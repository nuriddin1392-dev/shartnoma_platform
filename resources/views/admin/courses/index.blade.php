@extends('layouts.admin')

@section('title', 'Kurslarni Boshqarish')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Kurslarni Boshqarish</h2>
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Yangi kurs qo'shish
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
                        <th>Nomi</th>
                        <th>Soati</th>
                        <th>Narxi (so'm)</th>
                        <th class="text-end">Harakatlar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>
                                <strong>{{ $course->name }}</strong>
                                @if($course->pdf_template_id)
                                    <span class="badge bg-secondary">PDF #{{ $course->pdf_template_id }}</span>
                                @else
                                    <span class="badge bg-danger">Shablon biriktirilmagan</span>
                                @endif
                            </td>
                            <td>{{ $course->hours }} soat</td>
                            <td>{{ number_format($course->price, 0, '.', ' ') }} so'm</td>
                            <td class="text-end">
                                
                                <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil"></i> Tahrirlash
                                </a>
                                
                                <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Haqiqatdan ham ushbu kursni o\'chirmoqchimisiz?')">
                                        <i class="bi bi-trash"></i> O'chirish
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center p-4">Hozircha hech qanday kurslar qo'shilmagan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-end">
             {{ $courses->links() }}
        </div>

    </div>
</div>
@endsection