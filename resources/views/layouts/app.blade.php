<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SPK Naive Bayes</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome & Lib -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom Color Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#F5F5DC',
                        brown: '#8B4513',
                        lightBrown: '#D2691E',
                        darkCream: '#F0EAD6',
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Custom scrollbar for manual book */
        .manual-content {
            max-height: calc(100vh - 200px);
            overflow-y: auto;
        }
        .manual-content::-webkit-scrollbar {
            width: 8px;
        }
        .manual-content::-webkit-scrollbar-track {
            background: #F5F5DC;
        }
        .manual-content::-webkit-scrollbar-thumb {
            background: #8B4513;
            border-radius: 4px;
        }
        
        /* Code block styling */
        .code-block {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 1rem;
            border-radius: 0.5rem;
            font-family: 'Monaco', 'Courier New', monospace;
            overflow-x: auto;
        }
        
        .formula-box {
            background: linear-gradient(135deg, #F5F5DC 0%, #F0EAD6 100%);
            border: 2px solid #8B4513;
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin: 1rem 0;
        }
    </style>
</head>

<body class="bg-gray-50">

@if(Auth::check() && !request()->is('login', 'register'))
<div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gradient-to-b from-cream to-darkCream shadow-lg flex flex-col">

        <!-- LOGO -->
        <div class="p-6 border-b border-brown/20">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-brown flex items-center justify-center">
                    <i class="fas fa-brain text-white"></i>
                </div>
                <div>
                    <h1 class="font-bold text-brown">SPK Naive Bayes</h1>
                    <p class="text-xs text-brown/70">Sistem Pendukung Keputusan</p>
                </div>
            </div>
        </div>

        <!-- MENU -->
        <nav class="flex-1 p-4 space-y-1 text-sm">

            <!-- ITEM -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition
               {{ request()->routeIs('dashboard') ? 'bg-brown text-white' : 'text-brown/80 hover:bg-brown/10' }}">
                <i class="fas fa-tachometer-alt w-5 text-center"></i>
                Dashboard
            </a>

            <a href="{{ route('data.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition
               {{ request()->routeIs('data.*') && !request()->routeIs('data.create') && !request()->routeIs('data.import.*') ? 'bg-brown text-white' : 'text-brown/80 hover:bg-brown/10' }}">
                <i class="fas fa-database w-5 text-center"></i>
                Data SPK
            </a>

            <a href="{{ route('data.create') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition
               {{ request()->routeIs('data.create') ? 'bg-brown text-white' : 'text-brown/80 hover:bg-brown/10' }}">
                <i class="fas fa-plus-circle w-5 text-center"></i>
                Tambah Data
            </a>

            <a href="{{ route('data.import.form') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition
               {{ request()->routeIs('data.import.*') ? 'bg-brown text-white' : 'text-brown/80 hover:bg-brown/10' }}">
                <i class="fas fa-file-import w-5 text-center"></i>
                Import Data
            </a>

            <!-- MANUAL BOOK MENU -->
            <div class="pt-4 mt-4 border-t border-brown/20">
                <p class="text-xs uppercase text-brown/50 mb-2 px-3">Panduan</p>
                
                <a href="{{ route('manual.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition
                   {{ request()->routeIs('manual.*') ? 'bg-brown text-white' : 'text-brown/80 hover:bg-brown/10' }}">
                    <i class="fas fa-book w-5 text-center"></i>
                    Manual Book
                </a>
                
                <div class="ml-6 mt-1 space-y-1">
                    <a href="{{ route('manual.penggunaan') }}"
                       class="flex items-center gap-2 px-3 py-2 text-xs rounded-lg transition
                       {{ request()->routeIs('manual.penggunaan') ? 'bg-brown/20 text-brown' : 'text-brown/60 hover:bg-brown/10' }}">
                        <i class="fas fa-play-circle w-4 text-center"></i>
                        Cara Penggunaan
                    </a>
                    
                    <a href="{{ route('manual.perhitungan') }}"
                       class="flex items-center gap-2 px-3 py-2 text-xs rounded-lg transition
                       {{ request()->routeIs('manual.perhitungan') ? 'bg-brown/20 text-brown' : 'text-brown/60 hover:bg-brown/10' }}">
                        <i class="fas fa-calculator w-4 text-center"></i>
                        Cara Hitung
                    </a>
                    
                    <a href="{{ route('manual.contoh') }}"
                       class="flex items-center gap-2 px-3 py-2 text-xs rounded-lg transition
                       {{ request()->routeIs('manual.contoh') ? 'bg-brown/20 text-brown' : 'text-brown/60 hover:bg-brown/10' }}">
                        <i class="fas fa-list-alt w-4 text-center"></i>
                        Contoh Kasus
                    </a>
                </div>
            </div>

            @if(Auth::user()->isAdmin())
            <div class="pt-4 mt-4 border-t border-brown/20">
                <p class="text-xs uppercase text-brown/50 mb-2 px-3">Admin</p>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-brown/80 hover:bg-brown/10 transition">
                    <i class="fas fa-user-shield w-5 text-center"></i>
                    Admin Panel
                </a>
            </div>
            @endif

        </nav>

        <!-- USER -->
        <div class="p-4 border-t border-brown/20">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-brown/20 flex items-center justify-center">
                    <i class="fas fa-user text-brown"></i>
                </div>
                <div class="flex-1">
                    <p class="font-medium text-brown">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-brown/60">{{ Auth::user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-brown/60 hover:text-brown">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 overflow-auto">
        <!-- TOP BAR -->
        <header class="bg-white border-b shadow-sm px-6 py-4 flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-gray-800">@yield('page-title','Dashboard')</h2>
                <p class="text-sm text-gray-500">@yield('page-subtitle','SPK Naive Bayes')</p>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <!-- Quick Help Button -->
                <a href="{{ route('manual.index') }}"
                   class="bg-cream text-brown border border-brown px-4 py-2 rounded-lg hover:bg-darkCream transition">
                    <i class="fas fa-question-circle mr-1"></i> Bantuan
                </a>
                
                <a href="{{ route('data.create') }}"
                   class="bg-brown text-white px-4 py-2 rounded-lg hover:bg-lightBrown transition">
                    <i class="fas fa-plus mr-1"></i> Tambah
                </a>
                <a href="{{ route('data.export') }}"
                   class="bg-cream text-brown border border-brown px-4 py-2 rounded-lg hover:bg-darkCream transition">
                    <i class="fas fa-download mr-1"></i> Export
                </a>
            </div>
        </header>

        <!-- CONTENT -->
        <section class="p-6">
            <!-- Notifications -->
            @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                    <span class="text-green-700">{{ session('success') }}</span>
                </div>
            </div>
            @endif
            
            @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                    <span class="text-red-700">{{ session('error') }}</span>
                </div>
            </div>
            @endif
            
            @yield('content')
        </section>
    </main>
</div>
@else
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-cream to-brown/10">
    @yield('auth-content')
</div>
@endif

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
@stack('scripts')

<script>
    // MathJax for formulas
    MathJax = {
        tex: {
            inlineMath: [['$', '$'], ['\\(', '\\)']]
        },
        svg: {
            fontCache: 'global'
        }
    };
</script>
<script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-svg.js"></script>
</body>
</html>