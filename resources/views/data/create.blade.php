@extends('layouts.app')

@section('title', 'Tambah Data')
@section('page-title', 'Tambah Data Baru')
@section('page-subtitle', 'Input data baru untuk sistem SPK')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('data.index') }}" class="inline-flex items-center text-brown hover:underline">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Data
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-cream/30 px-6 py-4 border-b border-cream">
            <h2 class="text-xl font-semibold text-brown">Form Input Data</h2>
            <p class="text-gray-600 text-sm">Isi form berikut untuk menambahkan data baru</p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('data.store') }}" class="p-6">
            @csrf
            
            <div class="space-y-6">
                <!-- Nama -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Nama Data</label>
                    <input type="text" name="nama" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brown/50 focus:border-brown transition"
                           placeholder="Masukkan nama data"
                           value="{{ old('nama') }}">
                    @error('nama')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fitur -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <label class="block text-gray-700 font-medium">Fitur</label>
                        <span class="text-sm text-gray-500">Isi dengan nilai numerik (0-100)</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                        @for($i = 1; $i <= 5; $i++)
                        <div>
                            <label class="block text-gray-600 text-sm mb-2">Fitur {{ $i }}</label>
                            <div class="relative">
                                <input type="number" step="0.01" name="fitur{{ $i }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brown/50 focus:border-brown transition"
                                       placeholder="0.00"
                                       min="0" max="100"
                                       value="{{ old("fitur$i") }}">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-400">%</span>
                                </div>
                            </div>
                            @error("fitur$i")
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        @endfor
                    </div>
                </div>

                <!-- Kelas Asli (Opsional) -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Kelas Asli (Opsional)</label>
                    <p class="text-sm text-gray-500 mb-3">Isi jika data ini digunakan untuk training</p>
                    
                    <div class="grid grid-cols-3 gap-3">
                        @foreach(['Baik', 'Cukup', 'Kurang'] as $class)
                        <div>
                            <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-cream/30 cursor-pointer">
                                <input type="radio" name="kelas_asli" value="{{ $class }}"
                                       class="h-4 w-4 text-brown focus:ring-brown/50 border-gray-300"
                                       {{ old('kelas_asli') == $class ? 'checked' : '' }}>
                                <span class="ml-3 text-gray-700">{{ $class }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    @error('kelas_asli')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Preview Prediksi (Live) -->
                <div id="predictionPreview" class="hidden">
                    <div class="p-4 bg-brown/5 border border-brown/20 rounded-lg">
                        <h4 class="font-semibold text-brown mb-2">
                            <i class="fas fa-bolt mr-2"></i>Preview Prediksi
                        </h4>
                        <div id="predictionResult" class="text-gray-700">
                            <!-- Hasil prediksi akan muncul di sini -->
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('data.index') }}" 
                       class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <div class="flex gap-3">
                        <button type="button" onclick="previewPrediction()"
                                class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                            <i class="fas fa-eye mr-2"></i>Preview Prediksi
                        </button>
                        <button type="submit"
                                class="px-6 py-3 bg-brown text-white rounded-lg hover:bg-light-brown transition-colors">
                            <i class="fas fa-save mr-2"></i>Simpan Data
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Info Card -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <div class="flex items-start">
            <div class="text-blue-500 mr-3 mt-1">
                <i class="fas fa-info-circle"></i>
            </div>
            <div>
                <h4 class="font-semibold text-blue-800 mb-2">Informasi Penting</h4>
                <ul class="text-blue-700 space-y-1 text-sm">
                    <li>• Data akan langsung diprediksi menggunakan model Naive Bayes saat disimpan</li>
                    <li>• Isi Kelas Asli jika data ini digunakan untuk training model</li>
                    <li>• Fitur diisi dengan nilai antara 0-100 (dalam persen)</li>
                    <li>• Gunakan tombol "Preview Prediksi" untuk melihat hasil prediksi sebelum menyimpan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Preview prediction
    async function previewPrediction() {
        const formData = {
            fitur1: document.querySelector('[name="fitur1"]').value,
            fitur2: document.querySelector('[name="fitur2"]').value,
            fitur3: document.querySelector('[name="fitur3"]').value,
            fitur4: document.querySelector('[name="fitur4"]').value,
            fitur5: document.querySelector('[name="fitur5"]').value,
            _token: '{{ csrf_token() }}'
        };
        
        // Validasi input
        for (let i = 1; i <= 5; i++) {
            if (!formData[`fitur${i}`]) {
                alert(`Fitur ${i} harus diisi!`);
                return;
            }
        }
        
        try {
            const response = await fetch('{{ route("dashboard.quick-predict") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            
            if (response.ok) {
                const preview = document.getElementById('predictionResult');
                preview.innerHTML = `
                    <div class="mb-3">
                        <span class="text-lg font-bold text-brown">${result.kelas}</span>
                        <span class="ml-2 text-gray-600">(${result.probabilitas}%)</span>
                    </div>
                    <div class="space-y-1">
                        ${Object.entries(result.all_probabilities || {}).map(([cls, prob]) => `
                            <div class="flex justify-between text-sm">
                                <span>${cls}:</span>
                                <span class="font-medium">${prob}%</span>
                            </div>
                        `).join('')}
                    </div>
                `;
                
                document.getElementById('predictionPreview').classList.remove('hidden');
            } else {
                throw new Error(result.message || 'Gagal melakukan prediksi');
            }
        } catch (error) {
            alert('Terjadi kesalahan: ' + error.message);
        }
    }
    
    // Auto-format input
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
    });
</script>
@endpush
@endsection