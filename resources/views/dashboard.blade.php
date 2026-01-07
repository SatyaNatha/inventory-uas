@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white shadow rounded-xl p-6">
        <h3 class="text-gray-600 text-sm">Total Barang</h3>
        <p class="text-3xl font-semibold text-blue-600 mt-2">{{ $totalItems }}</p>
    </div>

    <div class="bg-white shadow rounded-xl p-6">
        <h3 class="text-gray-600 text-sm">Total Pengguna</h3>
        <p class="text-3xl font-semibold text-green-600 mt-2">{{ $totalUsers }}</p>
    </div>

    <div class="bg-white shadow rounded-xl p-6">
        <h3 class="text-gray-600 text-sm">Role Anda</h3>
        <p class="text-2xl font-semibold mt-2">{{ Auth::user()->role }}</p>
    </div>
</div>

<!-- Tombol Activity Logs -->
<div class="mt-6">
    <a href="{{ route('activity-logs.index') }}" 
       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
       Lihat Activity Logs
    </a>
</div>

<!-- Grafik Penambahan Barang -->
<div class="mt-10 bg-white rounded-xl shadow p-6">
    <h2 class="text-lg font-semibold mb-4">Grafik Penambahan Barang</h2>
    <canvas id="itemChart"></canvas>
</div>

<!-- Total Nilai Aset -->
<div class="bg-white shadow rounded-xl p-6 mt-6">
    <h3 class="text-gray-600 text-sm">Total Nilai Aset</h3>
    <p class="text-2xl font-semibold text-purple-600 mt-2">
        Rp {{ number_format($totalAsset, 0, ',', '.') }}
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('itemChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartData->pluck('date')) !!},
        datasets: [{
            label: 'Jumlah Barang',
            data: {!! json_encode($chartData->pluck('total')) !!},
            backgroundColor: 'rgba(59, 130, 246, 0.5)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection
