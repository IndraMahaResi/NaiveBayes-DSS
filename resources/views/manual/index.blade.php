@extends('layouts.app')

@section('title', 'Manual Book')
@section('page-title', 'Manual Book')
@section('page-subtitle', 'Panduan Lengkap Sistem SPK Naive Bayes')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-8 text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-brown/10 mb-4">
            <i class="fas fa-book text-brown text-3xl"></i>
        </div>
        <h1 class="text-3xl font-bold text-brown">Manual Book SPK Naive Bayes</h1>
        <p class="text-gray-600 mt-2">Panduan lengkap penggunaan dan pemahaman sistem</p>
    </div>

    <!-- Quick Navigation -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <a href="{{ route('manual.penggunaan') }}" 
           class="bg-white p-6 rounded-xl shadow border border-cream hover:shadow-lg hover:border-brown transition-all text-center">
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-play-circle text-blue-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800">Cara Penggunaan</h3>
            <p class="text-sm text-gray-500 mt-1">Step-by-step guide</p>
        </a>
        
        <a href="{{ route('manual.perhitungan') }}" 
           class="bg-white p-6 rounded-xl shadow border border-cream hover:shadow-lg hover:border-brown transition-all text-center">
            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-calculator text-green-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800">Cara Perhitungan</h3>
            <p class="text-sm text-gray-500 mt-1">Algoritma Naive Bayes</p>
        </a>
        
        <a href="{{ route('manual.contoh') }}" 
           class="bg-white p-6 rounded-xl shadow border border-cream hover:shadow-lg hover:border-brown transition-all text-center">
            <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-list-alt text-purple-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800">Contoh Kasus</h3>
            <p class="text-sm text-gray-500 mt-1">Studi kasus nyata</p>
        </a>
        
        <a href="{{ route('data.create') }}" 
           class="bg-white p-6 rounded-xl shadow border border-cream hover:shadow-lg hover:border-brown transition-all text-center">
            <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-rocket text-yellow-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800">Mulai Sekarang</h3>
            <p class="text-sm text-gray-500 mt-1">Coba sistem langsung</p>
        </a>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-8 manual-content">
            <!-- Introduction -->
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-brown mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-3"></i> Pengenalan Sistem
                </h2>
                <div class="prose max-w-none">
                    <p class="text-gray-700 mb-4">
                        <strong>Sistem Pendukung Keputusan (SPK) dengan Metode Naive Bayes</strong> adalah aplikasi web yang membantu pengambilan keputusan berdasarkan data historis menggunakan algoritma klasifikasi probabilistik.
                    </p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div class="bg-blue-50 p-5 rounded-lg">
                            <h4 class="font-semibold text-blue-800 mb-2">
                                <i class="fas fa-bullseye mr-2"></i> Tujuan Sistem
                            </h4>
                            <ul class="text-blue-700 space-y-2">
                                <li>• Membantu klasifikasi data ke dalam kategori tertentu</li>
                                <li>• Memberikan prediksi dengan tingkat akurasi tinggi</li>
                                <li>• Memvisualisasikan hasil analisis data</li>
                                <li>• Mempermudah pengambilan keputusan berdasarkan data</li>
                            </ul>
                        </div>
                        
                        <div class="bg-green-50 p-5 rounded-lg">
                            <h4 class="font-semibold text-green-800 mb-2">
                                <i class="fas fa-cogs mr-2"></i> Fitur Utama
                            </h4>
                            <ul class="text-green-700 space-y-2">
                                <li>• Manajemen data dengan CRUD lengkap</li>
                                <li>• Import/Export data Excel</li>
                                <li>• Training model Naive Bayes</li>
                                <li>• Prediksi real-time</li>
                                <li>• Dashboard dengan visualisasi data</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Quick Start -->
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-brown mb-4 flex items-center">
                    <i class="fas fa-bolt mr-3"></i> Quick Start
                </h2>
                
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                            <span class="font-bold">1</span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Import Data Training</h4>
                            <p class="text-gray-600">Import data yang sudah memiliki label/kategori untuk training model.</p>
                            <a href="{{ route('data.import.form') }}" class="inline-flex items-center mt-2 text-brown hover:underline">
                                <i class="fas fa-external-link-alt mr-1"></i> Ke halaman Import
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                            <span class="font-bold">2</span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Training Model</h4>
                            <p class="text-gray-600">Klik tombol "Training Model" di dashboard untuk melatih algoritma.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                            <span class="font-bold">3</span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Lakukan Prediksi</h4>
                            <p class="text-gray-600">Input data baru untuk mendapatkan prediksi kategori.</p>
                            <a href="{{ route('data.create') }}" class="inline-flex items-center mt-2 text-brown hover:underline">
                                <i class="fas fa-external-link-alt mr-1"></i> Tambah Data Baru
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- System Requirements -->
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-brown mb-4 flex items-center">
                    <i class="fas fa-server mr-3"></i> Requirements Sistem
                </h2>
                
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead class="bg-cream">
                            <tr>
                                <th class="px-4 py-3 text-left border">Komponen</th>
                                <th class="px-4 py-3 text-left border">Minimum</th>
                                <th class="px-4 py-3 text-left border">Rekomendasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b">
                                <td class="px-4 py-3 border">Data Training</td>
                                <td class="px-4 py-3 border">15 data per kelas</td>
                                <td class="px-4 py-3 border">30+ data per kelas</td>
                            </tr>
                            <tr class="border-b">
                                <td class="px-4 py-3 border">Jumlah Fitur</td>
                                <td class="px-4 py-3 border">3-5 fitur</td>
                                <td class="px-4 py-3 border">5-10 fitur</td>
                            </tr>
                            <tr class="border-b">
                                <td class="px-4 py-3 border">Jumlah Kelas</td>
                                <td class="px-4 py-3 border">2-3 kelas</td>
                                <td class="px-4 py-3 border">3-5 kelas</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 border">Format Data</td>
                                <td class="px-4 py-3 border">Numerik (0-100)</td>
                                <td class="px-4 py-3 border">Numerik dengan normalisasi</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Support -->
            <section>
                <div class="bg-gradient-to-r from-brown/10 to-cream/30 p-6 rounded-xl">
                    <div class="flex items-center">
                        <div class="mr-6">
                            <i class="fas fa-life-ring text-brown text-4xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-brown mb-2">Butuh Bantuan?</h3>
                            <p class="text-gray-700 mb-4">
                                Jika mengalami kesulitan atau memiliki pertanyaan, silakan hubungi:
                            </p>
                            <div class="flex flex-wrap gap-4">
                                <a href="{{ route('manual.penggunaan') }}" 
                                   class="bg-brown text-white px-5 py-2 rounded-lg hover:bg-lightBrown transition-colors">
                                    <i class="fas fa-book-open mr-2"></i>Lihat Panduan Detail
                                </a>
                                <a href="mailto:support@spk-naivebayes.com" 
                                   class="bg-white text-brown border border-brown px-5 py-2 rounded-lg hover:bg-cream transition-colors">
                                    <i class="fas fa-envelope mr-2"></i>Email Support
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection