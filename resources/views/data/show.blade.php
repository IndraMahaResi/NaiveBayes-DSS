@extends('layouts.app')

@section('title', 'Detail Data')
@section('page-title', 'Detail Data')
@section('page-subtitle', 'Informasi lengkap data SPK')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('data.index') }}" class="inline-flex items-center text-brown hover:underline">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Data
        </a>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-cream/30 px-6 py-4 border-b border-cream">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-brown">Detail Data</h2>
                    <p class="text-gray-600 text-sm">ID: {{ $data->id }}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('data.edit', $data->id) }}" 
                       class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('data.destroy', $data->id) }}" method="POST" 
                          onsubmit="return confirm('Hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Basic Info -->
                    <div class="bg-gray-50 p-5 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-4 flex items-center">
                            <i class="fas fa-info-circle text-brown mr-2"></i>Informasi Dasar
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Nama:</span>
                                <span class="font-medium">{{ $data->nama }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Dibuat:</span>
                                <span class="font-medium">{{ $data->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Diperbarui:</span>
                                <span class="font-medium">{{ $data->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Fitur -->
                    <div class="bg-gray-50 p-5 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-4 flex items-center">
                            <i class="fas fa-chart-bar text-brown mr-2"></i>Nilai Fitur
                        </h3>
                        <div class="space-y-4">
                            @for($i = 1; $i <= 5; $i++)
                            <div>
                                <div class="flex justify-between text-sm text-gray-600 mb-1">
                                    <span>Fitur {{ $i }}</span>
                                    <span>{{ $data->{"fitur$i"} }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-brown h-2 rounded-full" 
                                         style="width: {{ $data->{"fitur$i"} }}%"></div>
                                </div>
                            </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Prediction -->
                    <div class="bg-gradient-to-r from-brown/10 to-cream/30 p-5 rounded-lg border border-brown/20">
                        <h3 class="font-semibold text-gray-700 mb-4 flex items-center">
                            <i class="fas fa-bolt text-brown mr-2"></i>Hasil Prediksi
                        </h3>
                        
                        @if($data->kelas_prediksi)
                        <div class="text-center mb-6">
                            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-brown/10 mb-4">
                                <i class="fas fa-brain text-brown text-3xl"></i>
                            </div>
                            <h4 class="text-2xl font-bold text-brown">{{ $data->kelas_prediksi }}</h4>
                            <div class="text-3xl font-bold text-gray-800 mt-2">{{ $data->probabilitas }}%</div>
                            <p class="text-gray-600 mt-2">Probabilitas Prediksi</p>
                        </div>
                        
                        <div class="space-y-2">
                            <h5 class="font-medium text-gray-700">Distribusi Probabilitas:</h5>
                            @if(isset($allProbabilities['all_probabilities']))
                                @foreach($allProbabilities['all_probabilities'] as $class => $prob)
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">{{ $class }}</span>
                                    <div class="flex items-center space-x-3">
                                        <div class="w-32 bg-gray-200 rounded-full h-2">
                                            <div class="bg-brown h-2 rounded-full" 
                                                 style="width: {{ $prob }}%"></div>
                                        </div>
                                        <span class="font-medium text-gray-800 w-12 text-right">{{ $prob }}%</span>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                        @else
                        <div class="text-center py-8">
                            <i class="fas fa-question-circle text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-600">Belum ada prediksi</p>
                        </div>
                        @endif
                    </div>

                    <!-- Actual Class -->
                    <div class="bg-gray-50 p-5 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-4 flex items-center">
                            <i class="fas fa-check-circle text-brown mr-2"></i>Kelas Asli
                        </h3>
                        
                        @if($data->kelas_asli)
                        <div class="text-center">
                            <div class="inline-block px-6 py-3 bg-blue-100 text-blue-800 rounded-lg mb-3">
                                <span class="text-lg font-bold">{{ $data->kelas_asli }}</span>
                            </div>
                            
                            @if($data->kelas_prediksi)
                            <div class="mt-4 p-3 {{ $data->kelas_asli == $data->kelas_prediksi ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }} rounded-lg">
                                <div class="flex items-center">
                                    @if($data->kelas_asli == $data->kelas_prediksi)
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <span>Prediksi BENAR</span>
                                    @else
                                    <i class="fas fa-times-circle mr-2"></i>
                                    <span>Prediksi SALAH</span>
                                    @endif
                                </div>
                                <p class="text-sm mt-1">Prediksi: {{ $data->kelas_prediksi }}</p>
                            </div>
                            @endif
                        </div>
                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-minus-circle text-2xl text-gray-400 mb-2"></i>
                            <p class="text-gray-600">Belum ada kelas asli</p>
                            <a href="{{ route('data.edit', $data->id) }}" class="inline-block mt-2 text-brown hover:underline text-sm">
                                <i class="fas fa-edit mr-1"></i>Tambah kelas asli untuk training
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('data.edit', $data->id) }}" 
           class="bg-white p-4 rounded-lg shadow border border-gray-200 hover:border-brown/30 hover:shadow-md transition-all text-center">
            <i class="fas fa-edit text-brown text-xl mb-2"></i>
            <p class="font-medium">Edit Data</p>
            <p class="text-sm text-gray-500 mt-1">Perbarui informasi data</p>
        </a>
        
        <a href="{{ route('data.index') }}" 
           class="bg-white p-4 rounded-lg shadow border border-gray-200 hover:border-brown/30 hover:shadow-md transition-all text-center">
            <i class="fas fa-list text-brown text-xl mb-2"></i>
            <p class="font-medium">Daftar Data</p>
            <p class="text-sm text-gray-500 mt-1">Lihat semua data</p>
        </a>
        
        <button onclick="if(confirm('Hapus data ini?')) document.getElementById('deleteForm').submit()"
                class="bg-white p-4 rounded-lg shadow border border-gray-200 hover:border-red-300 hover:shadow-md transition-all text-center cursor-pointer">
            <i class="fas fa-trash text-red-500 text-xl mb-2"></i>
            <p class="font-medium">Hapus Data</p>
            <p class="text-sm text-gray-500 mt-1">Hapus permanen</p>
        </button>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" action="{{ route('data.destroy', $data->id) }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endsection