@extends('layouts.admin')

@section('title', 'Shartnomalar Ro\'yxati')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header-chart p-3" style="background-color: #fff; border-bottom: 1px solid #dee2e6;">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Oxirgi 7 kunlik arizalar</h5>
            <div>
                <button class="btn btn-outline-secondary btn-sm">Filtr <i class="bi bi-filter"></i></button>
            </div>
        </div>
        <canvas id="submissionChart" height="90"></canvas>
    </div>

    <div class="card-body p-4">
        
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center">
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" checked>
                    <label class="btn btn-sm btn-outline-primary" for="btnradio1">Barchasi</label>
                    <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
                    <label class="btn btn-sm btn-outline-primary" for="btnradio2">O'qilmaganlar</label>
                </div>
            </div>
            <div style="width: 300px;">
                <input type="text" class="form-control form-control-sm" placeholder="Shartnoma raqami orqali qidirish...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" style="--bs-table-hover-bg: #f1f1f1;">
                <thead class="table-light">
                    <tr>
                        <th>Shartnoma Raqami</th> 
                        <th>F.I.Sh.</th>
                        <th>Kurs Nomi</th>
                        <th>To'lov Holati (Status)</th>
                        <th>Yuborilgan Vaqti (Time)</th>
                        <th>Harakat (Action)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contracts as $contract)
                        <tr>
                            <td><strong>{{ $contract->contract_number }}</strong></td>
                            <td>{{ $contract->full_name }}</td>
                            <td>{{ $contract->course_name }}</td>
                            <td>
                                @if ($contract->is_paid)
                                    <span class="badge bg-success">To'langan</span>
                                @else
                                    <span class="badge bg-warning text-dark">Kutilmoqda</span>
                                @endif
                            </td>
                            <td>{{ $contract->created_at->diffForHumans() }}</td>
                            <td>
                                <a href="{{ route('admin.contracts.show', $contract->id) }}" class="btn btn-outline-primary btn-sm">
                                    Ko'rish
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center p-4">Hozircha hech qanday shartnomalar mavjud emas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <div>
                <span class="text-muted">Jami: {{ $contracts->total() }} ta shartnoma</span>
            </div>
            <div>
                {{ $contracts->links() }}
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Controller'dan kelgan ma'lumotlarni JavaScript'ga o'tkazamiz
        const chartLabels = @json($chartLabels ?? []); // Agar o'zgaruvchi bo'lmasa, xatolik bermasligi uchun
        const chartData = @json($chartData ?? []);   // Agar o'zgaruvchi bo'lmasa, xatolik bermasligi uchun

        // 2. Grafikni chizish uchun <canvas> elementini topamiz
        const ctx = document.getElementById('submissionChart').getContext('2d');
        
        // 3. Yangi grafik yaratamiz
        new Chart(ctx, {
            type: 'bar', // Grafik turi: Ustunli
            data: {
                labels: chartLabels, // X o'qi (Sanalar)
                datasets: [{
                    label: 'Arizalar Soni',
                    data: chartData, // Y o'qi (Shartnomalar soni)
                    backgroundColor: 'rgba(0, 123, 255, 0.7)',
                    borderColor: 'rgba(0, 123, 255, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false // Yuqoridagi 'Arizalar Soni' yozuvini yashirish
                    }
                }
            }
        });
    });
</script>
@endsection