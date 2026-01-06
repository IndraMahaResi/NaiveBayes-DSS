@extends('layouts.app')

@section('title', 'Cara Penggunaan')
@section('page-title', 'Cara Penggunaan Sistem')
@section('page-subtitle', 'Step-by-step guide untuk menggunakan SPK Naive Bayes')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <a href="{{ route('manual.index') }}" class="inline-flex items-center text-brown hover:underline mb-4">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Manual Book
                </a>
                <h1 class="text-3xl font-bold text-brown">Cara Penggunaan Sistem</h1>
                <p class="text-gray-600 mt-2">Panduan lengkap step-by-step untuk menggunakan semua fitur sistem</p>
            </div>
            <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center">
                <i class="fas fa-play-circle text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-8 manual-content">
            <!-- Table of Contents -->
            <div class="mb-10 p-6 bg-cream/30 rounded-xl">
                <h3 class="font-semibold text-brown mb-4 flex items-center">
                    <i class="fas fa-list-ol mr-2"></i> Daftar Isi
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="#section1" class="flex items-center p-3 bg-white rounded-lg hover:shadow transition">
                        <div class="w-8 h-8 rounded-full bg-brown/10 flex items-center justify-center mr-3">
                            <span class="text-brown font-bold">1</span>
                        </div>
                        <span class="text-gray-700">Setup Awal</span>
                    </a>
                    <a href="#section2" class="flex items-center p-3 bg-white rounded-lg hover:shadow transition">
                        <div class="w-8 h-8 rounded-full bg-brown/10 flex items-center justify-center mr-3">
                            <span class="text-brown font-bold">2</span>
                        </div>
                        <span class="text-gray-700">Import Data</span>
                    </a>
                    <a href="#section3" class="flex items-center p-3 bg-white rounded-lg hover:shadow transition">
                        <div class="w-8 h-8 rounded-full bg-brown/10 flex items-center justify-center mr-3">
                            <span class="text-brown font-bold">3</span>
                        </div>
                        <span class="text-gray-700">Training Model</span>
                    </a>
                    <a href="#section4" class="flex items-center p-3 bg-white rounded-lg hover:shadow transition">
                        <div class="w-8 h-8 rounded-full bg-brown/10 flex items-center justify-center mr-3">
                            <span class="text-brown font-bold">4</span>
                        </div>
                        <span class="text-gray-700">Prediksi Data</span>
                    </a>
                    <a href="#section5" class="flex items-center p-3 bg-white rounded-lg hover:shadow transition">
                        <div class="w-8 h-8 rounded-full bg-brown/10 flex items-center justify-center mr-3">
                            <span class="text-brown font-bold">5</span>
                        </div>
                        <span class="text-gray-700">Export Hasil</span>
                    </a>
                    <a href="#section6" class="flex items-center p-3 bg-white rounded-lg hover:shadow transition">
                        <div class="w-8 h-8 rounded-full bg-brown/10 flex items-center justify-center mr-3">
                            <span class="text-brown font-bold">6</span>
                        </div>
                        <span class="text-gray-700">Tips & Trik</span>
                    </a>
                </div>
            </div>

            <!-- Section 1: Setup Awal -->
            <section id="section1" class="mb-10 scroll-mt-20">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                        <span class="font-bold">1</span>
                    </div>
                    <h2 class="text-2xl font-bold text-brown">Setup Awal Sistem</h2>
                </div>
                
                <div class="space-y-6">
                    <div class="p-5 bg-gray-50 rounded-lg">
                        <h3 class="font-semibold text-gray-800 mb-3">1.1 Login / Register</h3>
                        <div class="flex items-start">
                            <div class="mr-4 mt-1">
                                <i class="fas fa-user text-brown"></i>
                            </div>
                            <div>
                                <p class="text-gray-700 mb-3">Untuk pertama kali menggunakan sistem, Anda perlu membuat akun:</p>
                                <ol class="list-decimal pl-5 space-y-2 text-gray-600">
                                    <li>Kunjungi halaman register</li>
                                    <li>Isi form dengan data diri lengkap</li>
                                    <li>Verifikasi email (jika diperlukan)</li>
                                    <li>Login dengan akun yang sudah dibuat</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-5 bg-gray-50 rounded-lg">
                        <h3 class="font-semibold text-gray-800 mb-3">1.2 Mengenal Dashboard</h3>
                        <p class="text-gray-700 mb-3">Setelah login, Anda akan masuk ke dashboard yang berisi:</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center p-3 bg-white rounded border">
                                <i class="fas fa-chart-bar text-green-500 mr-3"></i>
                                <div>
                                    <p class="font-medium">Statistik Data</p>
                                    <p class="text-sm text-gray-500">Total data, training data, akurasi</p>
                                </div>
                            </div>
                            <div class="flex items-center p-3 bg-white rounded border">
                                <i class="fas fa-bolt text-yellow-500 mr-3"></i>
                                <div>
                                    <p class="font-medium">Quick Predict</p>
                                    <p class="text-sm text-gray-500">Prediksi cepat tanpa simpan data</p>
                                </div>
                            </div>
                            <div class="flex items-center p-3 bg-white rounded border">
                                <i class="fas fa-brain text-purple-500 mr-3"></i>
                                <div>
                                    <p class="font-medium">Training Model</p>
                                    <p class="text-sm text-gray-500">Tombol untuk training algoritma</p>
                                </div>
                            </div>
                            <div class="flex items-center p-3 bg-white rounded border">
                                <i class="fas fa-history text-blue-500 mr-3"></i>
                                <div>
                                    <p class="font-medium">Data Terbaru</p>
                                    <p class="text-sm text-gray-500">5 data terakhir yang diinput</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 2: Import Data -->
            <section id="section2" class="mb-10 scroll-mt-20">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                        <span class="font-bold">2</span>
                    </div>
                    <h2 class="text-2xl font-bold text-brown">Import Data ke Sistem</h2>
                </div>
                
                <div class="space-y-6">
                    <div class="p-5 bg-blue-50 rounded-lg">
                        <h3 class="font-semibold text-blue-800 mb-3">2.1 Persiapan Data</h3>
                        <p class="text-blue-700 mb-3">Pastikan data Anda sudah dalam format yang benar:</p>
                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-blue-200">
                                <thead class="bg-blue-100">
                                    <tr>
                                        <th class="px-4 py-2 border text-left font-medium">Kolom</th>
                                        <th class="px-4 py-2 border text-left font-medium">Contoh</th>
                                        <th class="px-4 py-2 border text-left font-medium">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="px-4 py-2 border">NAMA</td>
                                        <td class="px-4 py-2 border">Mahasiswa A</td>
                                        <td class="px-4 py-2 border">Teks, wajib diisi</td>
                                    </tr>
                                    @for($i = 1; $i <= 5; $i++)
                                    <tr>
                                        <td class="px-4 py-2 border">FITUR{{ $i }}</td>
                                        <td class="px-4 py-2 border">85.5</td>
                                        <td class="px-4 py-2 border">Angka (0-100), wajib</td>
                                    </tr>
                                    @endfor
                                    <tr>
                                        <td class="px-4 py-2 border">KELAS_ASLI</td>
                                        <td class="px-4 py-2 border">Baik</td>
                                        <td class="px-4 py-2 border">Teks, opsional untuk training</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-5 bg-green-50 rounded-lg">
                            <h3 class="font-semibold text-green-800 mb-3">2.2 Download Template</h3>
                            <ol class="space-y-3 text-green-700">
                                <li class="flex items-start">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-200 text-green-800 mr-2 flex-shrink-0">1</span>
                                    <span>Klik menu <strong>"Import Data"</strong> di sidebar</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-200 text-green-800 mr-2 flex-shrink-0">2</span>
                                    <span>Klik tombol <strong>"Download Template"</strong></span>
                                </li>
                                <li class="flex items-start">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-200 text-green-800 mr-2 flex-shrink-0">3</span>
                                    <span>File Excel akan terdownload dengan format yang sudah benar</span>
                                </li>
                            </ol>
                            <a href="{{ route('data.template') }}" class="inline-flex items-center mt-4 text-green-700 hover:underline">
                                <i class="fas fa-download mr-2"></i> Download Template Sekarang
                            </a>
                        </div>
                        
                        <div class="p-5 bg-yellow-50 rounded-lg">
                            <h3 class="font-semibold text-yellow-800 mb-3">2.3 Upload Data</h3>
                            <ol class="space-y-3 text-yellow-700">
                                <li class="flex items-start">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-yellow-200 text-yellow-800 mr-2 flex-shrink-0">1</span>
                                    <span>Isi template dengan data Anda</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-yellow-200 text-yellow-800 mr-2 flex-shrink-0">2</span>
                                    <span>Simpan file dalam format .xlsx, .xls, atau .csv</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-yellow-200 text-yellow-800 mr-2 flex-shrink-0">3</span>
                                    <span>Drag & drop file ke area upload atau klik untuk memilih</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-yellow-200 text-yellow-800 mr-2 flex-shrink-0">4</span>
                                    <span>Klik <strong>"Mulai Import"</strong></span>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 3: Training Model -->
            <section id="section3" class="mb-10 scroll-mt-20">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                        <span class="font-bold">3</span>
                    </div>
                    <h2 class="text-2xl font-bold text-brown">Training Model Naive Bayes</h2>
                </div>
                
                <div class="space-y-6">
                    <div class="p-5 bg-purple-50 rounded-lg">
                        <h3 class="font-semibold text-purple-800 mb-3">3.1 Persiapan Training</h3>
                        <p class="text-purple-700 mb-4">Sebelum training model, pastikan:</p>
                        <ul class="text-purple-700 space-y-2">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle mt-1 mr-2 text-green-500"></i>
                                <span>Memiliki minimal <strong>10 data per kelas</strong> untuk training yang baik</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle mt-1 mr-2 text-green-500"></i>
                                <span>Data sudah memiliki <strong>kelas asli</strong> (label)</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle mt-1 mr-2 text-green-500"></i>
                                <span>Distribusi data antar kelas seimbang</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="p-5 bg-gray-50 rounded-lg">
                        <h3 class="font-semibold text-gray-800 mb-3">3.2 Proses Training</h3>
                        <div class="space-y-4">
                            <div class="flex items-center p-4 bg-white rounded border">
                                <div class="w-12 h-12 rounded-lg bg-brown/10 flex items-center justify-center mr-4">
                                    <i class="fas fa-brain text-brown"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium">Training Model</p>
                                    <p class="text-sm text-gray-500">Klik tombol "Training Model" di dashboard</p>
                                </div>
                                <a href="{{ route('dashboard') }}" class="text-brown hover:underline">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                            
                            <div class="p-4 bg-white rounded border">
                                <h4 class="font-medium text-gray-800 mb-2">Apa yang terjadi saat training?</h4>
                                <div class="space-y-3 text-gray-600">
                                    <div class="flex items-center">
                                        <i class="fas fa-calculator text-green-500 mr-3"></i>
                                        <span>Sistem menghitung <strong>mean</strong> dan <strong>variance</strong> untuk setiap fitur di setiap kelas</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-chart-bar text-blue-500 mr-3"></i>
                                        <span>Sistem menghitung <strong>probabilitas prior</strong> untuk setiap kelas</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-save text-purple-500 mr-3"></i>
                                        <span>Parameter model disimpan untuk digunakan dalam prediksi</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-5 bg-green-50 rounded-lg">
                        <h3 class="font-semibold text-green-800 mb-3">3.3 Evaluasi Model</h3>
                        <p class="text-green-700 mb-3">Setelah training, sistem akan menampilkan:</p>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="text-center p-4 bg-white rounded">
                                <div class="text-2xl font-bold text-green-600 mb-1">Akurasi</div>
                                <div class="text-sm text-gray-500">Persentase prediksi benar</div>
                            </div>
                            <div class="text-center p-4 bg-white rounded">
                                <div class="text-2xl font-bold text-blue-600 mb-1">Data Training</div>
                                <div class="text-sm text-gray-500">Jumlah data untuk training</div>
                            </div>
                            <div class="text-center p-4 bg-white rounded">
                                <div class="text-2xl font-bold text-purple-600 mb-1">Prediksi Benar</div>
                                <div class="text-sm text-gray-500">Jumlah prediksi yang benar</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 4: Prediksi Data -->
            <section id="section4" class="mb-10 scroll-mt-20">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                        <span class="font-bold">4</span>
                    </div>
                    <h2 class="text-2xl font-bold text-brown">Melakukan Prediksi</h2>
                </div>
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-5 bg-blue-50 rounded-lg">
                            <h3 class="font-semibold text-blue-800 mb-3">4.1 Prediksi Cepat (Quick Predict)</h3>
                            <p class="text-blue-700 mb-3">Untuk prediksi tanpa menyimpan data:</p>
                            <ol class="space-y-2 text-blue-700">
                                <li>Buka <strong>Dashboard</strong></li>
                                <li>Isi form "Prediksi Cepat" dengan nilai fitur</li>
                                <li>Klik tombol <strong>"Prediksi Sekarang"</strong></li>
                                <li>Hasil akan muncul di bawah form</li>
                            </ol>
                            <div class="mt-4 p-3 bg-white rounded border">
                                <p class="text-sm text-gray-600"><i class="fas fa-info-circle mr-1"></i> Data tidak disimpan, hanya untuk testing cepat</p>
                            </div>
                        </div>
                        
                        <div class="p-5 bg-green-50 rounded-lg">
                            <h3 class="font-semibold text-green-800 mb-3">4.2 Prediksi dengan Simpan Data</h3>
                            <p class="text-green-700 mb-3">Untuk prediksi dan menyimpan data:</p>
                            <ol class="space-y-2 text-green-700">
                                <li>Klik menu <strong>"Tambah Data"</strong></li>
                                <li>Isi semua field dalam form</li>
                                <li>Klik <strong>"Simpan Data"</strong></li>
                                <li>Data akan disimpan dan diprediksi</li>
                            </ol>
                            <a href="{{ route('data.create') }}" class="inline-flex items-center mt-4 text-green-700 hover:underline">
                                <i class="fas fa-external-link-alt mr-2"></i> Ke halaman Tambah Data
                            </a>
                        </div>
                    </div>
                    
                    <div class="p-5 bg-gray-50 rounded-lg">
                        <h3 class="font-semibold text-gray-800 mb-3">4.3 Interpretasi Hasil Prediksi</h3>
                        <div class="space-y-4">
                            <div class="flex items-center p-3 bg-white rounded border">
                                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-check text-green-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Kelas Prediksi</p>
                                    <p class="text-sm text-gray-500">Kategori hasil prediksi (Baik/Cukup/Kurang)</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center p-3 bg-white rounded border">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-percentage text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Probabilitas</p>
                                    <p class="text-sm text-gray-500">Tingkat keyakinan prediksi (0-100%)</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center p-3 bg-white rounded border">
                                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-chart-pie text-purple-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Distribusi Probabilitas</p>
                                    <p class="text-sm text-gray-500">Probabilitas untuk setiap kelas</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 5: Export Hasil -->
            <section id="section5" class="mb-10 scroll-mt-20">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                        <span class="font-bold">5</span>
                    </div>
                    <h2 class="text-2xl font-bold text-brown">Export Hasil Analisis</h2>
                </div>
                
                <div class="space-y-6">
                    <div class="p-5 bg-yellow-50 rounded-lg">
                        <h3 class="font-semibold text-yellow-800 mb-3">5.1 Export Data ke Excel</h3>
                        <div class="flex items-start">
                            <div class="mr-4">
                                <i class="fas fa-file-excel text-green-500 text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-yellow-700 mb-3">Untuk mengexport semua data:</p>
                                <ol class="space-y-2 text-yellow-700">
                                    <li>Buka halaman <strong>"Data SPK"</strong></li>
                                    <li>Klik tombol <strong>"Export"</strong> di kanan atas</li>
                                    <li>File Excel akan terdownload dengan format:</li>
                                </ol>
                                <div class="mt-3 overflow-x-auto">
                                    <table class="min-w-full border border-yellow-200 text-sm">
                                        <thead class="bg-yellow-100">
                                            <tr>
                                                <th class="px-3 py-2 border">NO</th>
                                                <th class="px-3 py-2 border">NAMA</th>
                                                <th class="px-3 py-2 border">FITUR 1-5</th>
                                                <th class="px-3 py-2 border">KELAS</th>
                                                <th class="px-3 py-2 border">PREDIKSI</th>
                                                <th class="px-3 py-2 border">PROBABILITAS</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-5 bg-blue-50 rounded-lg">
                        <h3 class="font-semibold text-blue-800 mb-3">5.2 Filter Data Sebelum Export</h3>
                        <p class="text-blue-700 mb-3">Anda bisa filter data sebelum export:</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-3 bg-white rounded border">
                                <p class="font-medium">Search</p>
                                <p class="text-sm text-gray-500">Cari data berdasarkan nama atau kelas</p>
                            </div>
                            <div class="p-3 bg-white rounded border">
                                <p class="font-medium">Filter Kelas</p>
                                <p class="text-sm text-gray-500">Filter berdasarkan kelas prediksi</p>
                            </div>
                            <div class="p-3 bg-white rounded border">
                                <p class="font-medium">Sorting</p>
                                <p class="text-sm text-gray-500">Urutkan berdasarkan kolom tertentu</p>
                            </div>
                            <div class="p-3 bg-white rounded border">
                                <p class="font-medium">Pagination</p>
                                <p class="text-sm text-gray-500">Navigasi halaman data</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 6: Tips & Trik -->
            <section id="section6" class="scroll-mt-20">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                        <span class="font-bold">6</span>
                    </div>
                    <h2 class="text-2xl font-bold text-brown">Tips & Trik Penggunaan</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-5 bg-green-50 rounded-lg">
                        <h3 class="font-semibold text-green-800 mb-3">
                            <i class="fas fa-lightbulb mr-2"></i> Tips untuk Akurasi Tinggi
                        </h3>
                        <ul class="space-y-3 text-green-700">
                            <li class="flex items-start">
                                <i class="fas fa-check mt-1 mr-2"></i>
                                <span>Gunakan minimal <strong>15 data training per kelas</strong></span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check mt-1 mr-2"></i>
                                <span>Pastikan data training <strong>representatif</strong> dan <strong>seimbang</strong></span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check mt-1 mr-2"></i>
                                <span>Normalisasi data jika range fitur sangat berbeda</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check mt-1 mr-2"></i>
                                <span>Hapus outlier yang bisa mengganggu perhitungan mean</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="p-5 bg-blue-50 rounded-lg">
                        <h3 class="font-semibold text-blue-800 mb-3">
                            <i class="fas fa-bolt mr-2"></i> Shortcut & Fitur Tersembunyi
                        </h3>
                        <ul class="space-y-3 text-blue-700">
                            <li class="flex items-start">
                                <kbd class="bg-gray-800 text-white px-2 py-1 rounded text-sm mr-2">Ctrl+F</kbd>
                                <span>Quick search di halaman data</span>
                            </li>
                            <li class="flex items-start">
                                <kbd class="bg-gray-800 text-white px-2 py-1 rounded text-sm mr-2">Enter</kbd>
                                <span>Submit form tanpa klik tombol</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-mouse-pointer mt-1 mr-2"></i>
                                <span>Double klik data untuk melihat detail</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-trash-alt mt-1 mr-2"></i>
                                <span>Reset data dari dropdown reset di halaman data</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="mt-6 p-5 bg-purple-50 rounded-lg">
                    <h3 class="font-semibold text-purple-800 mb-3">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Troubleshooting
                    </h3>
                    <div class="space-y-4">
                        <div class="p-3 bg-white rounded border">
                            <p class="font-medium text-red-600">Problem: Akurasi model rendah</p>
                            <p class="text-sm text-gray-600 mt-1">Solution: Tambah data training, pastikan data seimbang, cek outlier</p>
                        </div>
                        <div class="p-3 bg-white rounded border">
                            <p class="font-medium text-red-600">Problem: Import data gagal</p>
                            <p class="text-sm text-gray-600 mt-1">Solution: Download template, pastikan format sesuai, cek tipe data</p>
                        </div>
                        <div class="p-3 bg-white rounded border">
                            <p class="font-medium text-red-600">Problem: Prediksi tidak akurat</p>
                            <p class="text-sm text-gray-600 mt-1">Solution: Training ulang model dengan data yang lebih banyak</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Action Buttons -->
            <div class="mt-10 pt-8 border-t border-gray-200">
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="{{ route('dashboard') }}" 
                       class="bg-brown text-white px-6 py-3 rounded-lg font-semibold hover:bg-lightBrown transition-colors">
                        <i class="fas fa-play mr-2"></i>Mulai Gunakan Sistem
                    </a>
                    <a href="{{ route('manual.perhitungan') }}" 
                       class="bg-white text-brown border border-brown px-6 py-3 rounded-lg font-semibold hover:bg-cream transition-colors">
                        <i class="fas fa-calculator mr-2"></i>Pelajari Cara Hitung
                    </a>
                    <a href="{{ route('manual.contoh') }}" 
                       class="bg-white text-brown border border-brown px-6 py-3 rounded-lg font-semibold hover:bg-cream transition-colors">
                        <i class="fas fa-list-alt mr-2"></i>Lihat Contoh Kasus
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Highlight current section
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute('id');
                const link = document.querySelector(`a[href="#${id}"]`);
                if (link) {
                    document.querySelectorAll('a[href^="#"]').forEach(l => {
                        l.classList.remove('bg-brown', 'text-white');
                        l.classList.add('bg-white', 'text-gray-700');
                    });
                    link.classList.remove('bg-white', 'text-gray-700');
                    link.classList.add('bg-brown', 'text-white');
                }
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('section[id]').forEach(section => {
        observer.observe(section);
    });
</script>
@endpush
@endsection