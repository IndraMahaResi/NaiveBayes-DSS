@extends('layouts.app')

@section('title', 'Contoh Kasus')
@section('page-title', 'Contoh Kasus Nyata')
@section('page-subtitle', 'Studi kasus penerapan SPK Naive Bayes')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <a href="{{ route('manual.index') }}" class="inline-flex items-center text-brown hover:underline mb-4">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Manual Book
                </a>
                <h1 class="text-3xl font-bold text-brown">Contoh Kasus Nyata</h1>
                <p class="text-gray-600 mt-2">Studi kasus penerapan SPK Naive Bayes di berbagai bidang</p>
            </div>
            <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center">
                <i class="fas fa-list-alt text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-8 manual-content">
            <!-- Case Study Navigation -->
            <div class="mb-10">
                <div class="flex flex-wrap gap-2 mb-6">
                    <button onclick="showCase(1)" class="case-btn active px-4 py-2 rounded-lg bg-brown text-white">
                        <i class="fas fa-graduation-cap mr-2"></i>Seleksi Beasiswa
                    </button>
                    <button onclick="showCase(2)" class="case-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">
                        <i class="fas fa-briefcase mr-2"></i>Rekrutmen Karyawan
                    </button>
                    <button onclick="showCase(3)" class="case-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">
                        <i class="fas fa-heartbeat mr-2"></i>Diagnosis Medis
                    </button>
                    <button onclick="showCase(4)" class="case-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">
                        <i class="fas fa-shopping-cart mr-2"></i>Analisis Produk
                    </button>
                </div>
            </div>

            <!-- Case Study 1: Scholarship -->
            <div id="case1" class="case-content">
                <!-- ... konten case study 1 ... -->
            </div>

            <!-- Case Study 2: Recruitment -->
            <div id="case2" class="case-content hidden">
                <!-- ... konten case study 2 ... -->
            </div>

            <!-- Download Sample Data -->
            <div class="mt-10 p-6 bg-gradient-to-r from-brown/10 to-cream/30 rounded-xl">
                <div class="flex items-center">
                    <div class="mr-6">
                        <i class="fas fa-download text-brown text-3xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-semibold text-brown mb-2">Download Data Contoh</h3>
                        <p class="text-gray-700 mb-4">
                            Download dataset lengkap untuk mencoba semua contoh kasus di atas:
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('data.template') }}" 
                               class="bg-brown text-white px-5 py-2 rounded-lg hover:bg-lightBrown transition-colors">
                                <i class="fas fa-file-excel mr-2"></i>Template Excel
                            </a>
                            <a href="#" onclick="downloadCSV()" 
                               class="bg-white text-brown border border-brown px-5 py-2 rounded-lg hover:bg-cream transition-colors">
                                <i class="fas fa-file-csv mr-2"></i>Data CSV Lengkap
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Case study navigation
    function showCase(caseNumber) {
        // Hide all cases
        document.querySelectorAll('.case-content').forEach(el => {
            el.classList.add('hidden');
        });
        
        // Remove active from all buttons
        document.querySelectorAll('.case-btn').forEach(btn => {
            btn.classList.remove('active', 'bg-brown', 'text-white');
            btn.classList.add('bg-gray-200', 'text-gray-700');
        });
        
        // Show selected case
        document.getElementById(`case${caseNumber}`).classList.remove('hidden');
        
        // Activate selected button
        event.target.classList.remove('bg-gray-200', 'text-gray-700');
        event.target.classList.add('active', 'bg-brown', 'text-white');
    }
    
    // Download CSV function
    function downloadCSV() {
        const csvContent = `nama,fitur1,fitur2,fitur3,fitur4,fitur5,kelas_asli\n` +
                          `Mahasiswa A,85,90,88,92,87,Baik\n` +
                          `Mahasiswa B,82,85,90,88,86,Baik\n` +
                          `...`; // Lengkapi dengan data
                          
        const blob = new Blob([csvContent], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'dataset-contoh.csv';
        a.click();
    }
</script>
@endpush
@endsection