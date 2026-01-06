@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('auth-content')
<div class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-yellow-100 mb-6">
                <i class="fas fa-ban text-yellow-500 text-4xl"></i>
            </div>
            <h1 class="text-6xl font-bold text-yellow-600 mb-4">403</h1>
            <h2 class="text-2xl font-semibold text-gray-800 mb-3">Akses Ditolak</h2>
            <p class="text-gray-600">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        </div>
        
        <div class="space-y-4">
            <a href="{{ url('/') }}" 
               class="inline-block w-full md:w-auto px-6 py-3 bg-brown text-white rounded-lg font-semibold hover:bg-light-brown transition-colors">
                <i class="fas fa-home mr-2"></i>Kembali ke Dashboard
            </a>
            @if(Auth::check())
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" 
                        class="inline-block w-full md:w-auto px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                    <i class="fas fa-sign-out-alt mr-2"></i>Login sebagai User Lain
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection