@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('auth-content')
<div class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-red-100 mb-6">
                <i class="fas fa-exclamation-triangle text-red-500 text-4xl"></i>
            </div>
            <h1 class="text-6xl font-bold text-red-600 mb-4">404</h1>
            <h2 class="text-2xl font-semibold text-gray-800 mb-3">Halaman Tidak Ditemukan</h2>
            <p class="text-gray-600">Halaman yang Anda cari tidak ditemukan atau telah dipindahkan.</p>
        </div>
        
        <div class="space-y-4">
            <a href="{{ url('/') }}" 
               class="inline-block w-full md:w-auto px-6 py-3 bg-brown text-white rounded-lg font-semibold hover:bg-light-brown transition-colors">
                <i class="fas fa-home mr-2"></i>Kembali ke Dashboard
            </a>
            <a href="{{ url()->previous() }}" 
               class="inline-block w-full md:w-auto px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Halaman Sebelumnya
            </a>
        </div>
    </div>
</div>
@endsection