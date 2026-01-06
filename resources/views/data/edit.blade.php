@extends('layouts.app')

@section('title', 'Edit Data')
@section('page-title', 'Edit Data')
@section('page-subtitle', 'Perbarui data yang sudah ada')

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
            <h2 class="text-xl font-semibold text-brown">Edit Data</h2>
            <p class="text-gray-600 text-sm">Perbarui informasi data yang sudah ada</p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('data.update', $data->id) }}" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Current Prediction -->
                <div class="p-4 bg-brown/5 border border-brown/20 rounded-lg">
                    <h4 class="font-semibold text-brown mb-2">Prediksi Saat Ini</h4>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-lg font-bold">{{ $data->kelas_prediksi ?? '-' }}</span>
                            <span class="ml-2 text-gray-600">{{ $data->probabilitas ?? 0 }}%</span>
                        </div>
                        <span class="text-sm text-gray-500">
                            Terakhir update: {{ $data->updated_at->format('d/m/Y H:i') }}
                        </span>
                    </div>
                </div>

                <!-- Nama -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Nama Data</label>
                    <input type="text" name="nama" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brown/50 focus:border-brown transition"
                           value="{{ old('nama', $data->nama) }}">
                    @error('nama')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fitur -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <label class="block text-gray-700 font-medium">Fitur</label>
                        <span class="text-sm text-gray-500">Nilai antara 0-100</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                        @for($i = 1; $i <= 5; $i++)
                        <div>
                            <label class="block text-gray-600 text-sm mb-2">Fitur {{ $i }}</label>
                            <div class="relative">
                                <input type="number" step="0.01" name="fitur{{ $i }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brown/50 focus:border-brown transition"
                                       min="0" max="100"
                                       value="{{ old("fitur$i", $data->{"fitur$i"}) }}">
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

                <!-- Kelas Asli -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Kelas Asli</label>
                    <p class="text-sm text-gray-500 mb-3">Isi jika data ini digunakan untuk training</p>
                    
                    <div class="grid grid-cols-3 gap-3">
                        @foreach(['Baik', 'Cukup', 'Kurang'] as $class)
                        <div>
                            <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-cream/30 cursor-pointer">
                                <input type="radio" name="kelas_asli" value="{{ $class }}"
                                       class="h-4 w-4 text-brown focus:ring-brown/50 border-gray-300"
                                       {{ old('kelas_asli', $data->kelas_asli) == $class ? 'checked' : '' }}>
                                <span class="ml-3 text-gray-700">{{ $class }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-2">
                        <label class="flex items-center">
                            <input type="radio" name="kelas_asli" value=""
                                   class="h-4 w-4 text-brown focus:ring-brown/50 border-gray-300"
                                   {{ empty(old('kelas_asli', $data->kelas_asli)) ? 'checked' : '' }}>
                            <span class="ml-3 text-gray-700">Tidak ada (hanya prediksi)</span>
                        </label>
                    </div>
                    @error('kelas_asli')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('data.index') }}" 
                       class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <div class="flex gap-3">
                        <button type="button" onclick="if(confirm('Hapus data ini?')) document.getElementById('deleteForm').submit()"
                                class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Hapus
                        </button>
                        <button type="submit"
                                class="px-6 py-3 bg-brown text-white rounded-lg hover:bg-light-brown transition-colors">
                            <i class="fas fa-save mr-2"></i>Perbarui Data
                        </button>
                    </div>
                </div>
            </div>
        </form>
        
        <!-- Delete Form -->
        <form id="deleteForm" action="{{ route('data.destroy', $data->id) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection