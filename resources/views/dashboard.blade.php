@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Welcome Card -->
    <div class="bg-white rounded-xl shadow-md p-6 border border-cream">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-brown">
                    Selamat Datang, {{ optional(Auth::user())->name ?? 'Pengguna' }}!
                </h1>
                <p class="text-gray-600 mt-2">
                    Sistem Pendukung Keputusan dengan Metode Naive Bayes
                </p>
            </div>
            <div class="w-16 h-16 rounded-full bg-brown/10 flex items-center justify-center">
                <i class="fas fa-brain text-brown text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mr-4">
                    <i class="fas fa-database text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Data</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ $totalData ?? 0 }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center mr-4">
                    <i class="fas fa-graduation-cap text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Data Training</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ $trainingData ?? 0 }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center mr-4">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Akurasi Model</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ $evaluation['accuracy'] ?? 0 }}%
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center mr-4">
                    <i class="fas fa-check-circle text-yellow-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Prediksi Benar</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ $evaluation['correct'] ?? 0 }}/{{ $evaluation['total'] ?? 0 }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Manual Book Card -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Butuh Bantuan?</h3>
                <p class="text-gray-600 text-sm">Pelajari cara menggunakan sistem dengan Manual Book</p>
            </div>
            <a href="{{ route('manual.index') }}"
                class="bg-cream text-brown border border-brown px-5 py-2 rounded-lg hover:bg-darkCream transition-colors">
                <i class="fas fa-book mr-2"></i>Buka Manual Book
            </a>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Quick Predict -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Prediksi Cepat</h3>

            <form action="{{ route('dashboard.quick-predict') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-4">
                    @foreach(range(1, 5) as $i)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Fitur {{ $i }}
                        </label>
                        <input type="number" step="0.01" name="fitur{{ $i }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brown/50 focus:border-brown"
                            placeholder="0.00" required>
                    </div>
                    @endforeach
                </div>

                <div class="flex justify-between">
                    <button type="submit" class="btn-primary px-6 py-2">
                        <i class="fas fa-bolt mr-2"></i>Prediksi Sekarang
                    </button>
                    <button type="button" onclick="this.form.reset()" class="btn-secondary px-6 py-2">
                        Reset
                    </button>
                </div>
            </form>

            @if(session()->has('prediction'))
            @php($prediction = session('prediction'))
            <div class="mt-6 p-4 bg-brown/5 border border-brown/20 rounded-lg">
                <h4 class="font-semibold text-brown mb-2">Hasil Prediksi:</h4>
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-lg font-bold">
                            {{ $prediction['kelas'] ?? '-' }}
                        </span>
                        <span class="ml-2 text-gray-600">
                            {{ $prediction['probabilitas'] ?? 0 }}%
                        </span>
                    </div>
                    <div>
                        @foreach(($prediction['all_probabilities'] ?? []) as $class => $prob)
                        <div class="text-sm text-gray-600">
                            {{ $class }}: {{ $prob }}%
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Model Actions -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Manajemen Model</h3>

            <div class="space-y-4">
                <form action="{{ route('dashboard.train') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full btn-primary py-3 rounded-lg">
                        <i class="fas fa-brain mr-2"></i>Training Model
                    </button>
                </form>

                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('data.export') }}" class="btn-secondary py-3 rounded-lg text-center">
                        <i class="fas fa-file-export mr-2"></i>Export Data
                    </a>
                    <a href="{{ route('data.import.form') }}" class="btn-secondary py-3 rounded-lg text-center">
                        <i class="fas fa-file-import mr-2"></i>Import Data
                    </a>
                </div>
            </div>

            @if(!empty($modelStats))
            <div class="mt-6 pt-4 border-t border-gray-200">
                <h4 class="font-semibold text-gray-700 mb-2">Statistik Model:</h4>
                @foreach($modelStats as $class => $stats)
                <div class="mb-2 p-2 bg-gray-50 rounded">
                    <div class="font-medium text-brown">{{ $class }}</div>
                    <div class="text-sm text-gray-600">
                        Prob: {{ $stats['probabilitas'] ?? 0 }} |
                        Data: {{ $stats['jumlah_data'] ?? 0 }}
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

    </div>

    <!-- Charts & Recent Data -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Kelas</h3>
            <canvas id="classChart" height="250"></canvas>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Data Terbaru</h3>
                <a href="{{ route('data.index') }}" class="text-sm text-brown hover:underline">
                    Lihat Semua →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-cream/50">
                        <tr>
                            <th class="px-4 py-2 text-left">Nama</th>
                            <th class="px-4 py-2 text-left">Prediksi</th>
                            <th class="px-4 py-2 text-left">Prob</th>
                            <th class="px-4 py-2 text-left">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentData ?? [] as $data)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">
                                {{ \Illuminate\Support\Str::limit($data->nama ?? '-', 20) }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $data->kelas_prediksi == 'Baik' ? 'bg-green-100 text-green-800' :
                                           ($data->kelas_prediksi == 'Cukup' ? 'bg-yellow-100 text-yellow-800' :
                                           'bg-red-100 text-red-800') }}">
                                    {{ $data->kelas_prediksi ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                {{ $data->probabilitas ?? 0 }}%
                            </td>
                            <td class="px-4 py-3 text-gray-500">
                                {{ optional($data->created_at)->format('d/m H:i') ?? '-' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const labels = @json(array_keys($classDistribution ?? []));
        const values = @json(array_values($classDistribution ?? []));

        if (labels.length > 0) {
            const ctx = document.getElementById('classChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: [
                            'rgba(139, 69, 19, 0.7)',
                            'rgba(210, 105, 30, 0.7)',
                            'rgba(245, 245, 220, 0.7)',
                            'rgba(240, 234, 214, 0.7)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        setTimeout(() => {
            if (!document.hidden) {
                window.location.reload();
            }
        }, 30000);
    });
</script>
@endpush
@endsection