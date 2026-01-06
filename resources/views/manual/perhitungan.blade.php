@extends('layouts.app')

@section('title', 'Cara Perhitungan Naive Bayes')
@section('page-title', 'Algoritma Perhitungan')
@section('page-subtitle', 'Penjelasan detail cara kerja Naive Bayes')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <a href="{{ route('manual.index') }}" class="inline-flex items-center text-brown hover:underline mb-4">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Manual Book
                </a>
                <h1 class="text-3xl font-bold text-brown">Cara Perhitungan Naive Bayes</h1>
                <p class="text-gray-600 mt-2">Penjelasan matematis dan algoritma di balik sistem SPK</p>
            </div>
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
                <i class="fas fa-calculator text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-8 manual-content">
            <!-- Teorema Bayes -->
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-brown mb-6 flex items-center">
                    <i class="fas fa-square-root-alt mr-3"></i> 1. Teorema Bayes Dasar
                </h2>
                
                <div class="formula-box mb-6">
                    <div class="text-center text-2xl font-bold text-brown mb-4">
                        $$P(C|X) = \frac{P(C) \times P(X|C)}{P(X)}$$
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-white rounded-lg">
                            <p class="font-semibold text-gray-800 mb-2">Keterangan Simbol:</p>
                            <ul class="space-y-2 text-gray-700">
                                <li>$P(C|X)$ = Probabilitas kelas $C$ diberikan data $X$ <span class="text-green-600">(Posterior)</span></li>
                                <li>$P(C)$ = Probabilitas kelas $C$ <span class="text-blue-600">(Prior)</span></li>
                                <li>$P(X|C)$ = Probabilitas data $X$ diberikan kelas $C$ <span class="text-purple-600">(Likelihood)</span></li>
                                <li>$P(X)$ = Probabilitas data $X$ <span class="text-gray-600">(Evidence)</span></li>
                            </ul>
                        </div>
                        <div class="p-4 bg-white rounded-lg">
                            <p class="font-semibold text-gray-800 mb-2">Dalam konteks SPK:</p>
                            <ul class="space-y-2 text-gray-700">
                                <li><strong>$C$</strong> = Kelas (Baik/Cukup/Kurang)</li>
                                <li><strong>$X$</strong> = Fitur input [F1, F2, F3, F4, F5]</li>
                                <li><strong>$P(C|X)$</strong> = Probabilitas data termasuk kelas tertentu</li>
                                <li><strong>Tujuan</strong>: Cari $C$ yang memaksimalkan $P(C|X)$</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Asumsi Naive -->
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-brown mb-6 flex items-center">
                    <i class="fas fa-assistive-listening-systems mr-3"></i> 2. Asumsi "Naive" Bayes
                </h2>
                
                <div class="p-6 bg-yellow-50 rounded-xl border border-yellow-200">
                    <div class="flex items-start">
                        <div class="mr-4">
                            <i class="fas fa-exclamation-triangle text-yellow-500 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-yellow-800 mb-3">Asumsi Independensi Fitur</h3>
                            <p class="text-yellow-700 mb-4">
                                Naive Bayes mengasumsikan semua fitur <strong>independen</strong> (tidak berkorelasi) satu sama lain. 
                                Ini menyederhanakan perhitungan:
                            </p>
                            <div class="formula-box">
                                <div class="text-center text-xl font-bold text-brown">
                                    $$P(X|C) = P(x_1|C) \times P(x_2|C) \times \dots \times P(x_n|C)$$
                                </div>
                                <p class="text-center text-gray-600 mt-2">
                                    = ∏ P(fiturᵢ | kelas)
                                </p>
                            </div>
                            <div class="mt-4 p-4 bg-white rounded-lg">
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-info-circle mr-1"></i> 
                                    Meski dalam realita fitur mungkin berkorelasi, asumsi ini membuat algoritma:
                                    <span class="text-green-600">cepat</span>, 
                                    <span class="text-green-600">efisien</span>, dan 
                                    <span class="text-green-600">tetap akurat</span> untuk banyak kasus.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Gaussian Naive Bayes -->
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-brown mb-6 flex items-center">
                    <i class="fas fa-chart-line mr-3"></i> 3. Gaussian Naive Bayes
                </h2>
                
                <div class="space-y-6">
                    <div class="p-6 bg-blue-50 rounded-xl">
                        <h3 class="font-semibold text-blue-800 mb-4">Untuk Data Numerik (Fitur Kita)</h3>
                        <p class="text-blue-700 mb-4">
                            Karena fitur kita berupa angka (0-100), kita menggunakan <strong>Gaussian (Normal) Distribution</strong>:
                        </p>
                        
                        <div class="formula-box">
                            <div class="text-center text-xl font-bold text-brown">
                                $$P(x_i|C) = \frac{1}{\sqrt{2\pi\sigma^2_C}} \exp\left(-\frac{(x_i - \mu_C)^2}{2\sigma^2_C}\right)$$
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div class="p-4 bg-white rounded-lg">
                                    <p class="font-semibold text-gray-800 mb-2">Parameter yang dihitung:</p>
                                    <ul class="space-y-2 text-gray-700">
                                        <li>$\mu_C$ = <strong>Mean</strong> (rata-rata) fitur $i$ di kelas $C$</li>
                                        <li>$\sigma^2_C$ = <strong>Variance</strong> (keragaman) fitur $i$ di kelas $C$</li>
                                        <li>$x_i$ = Nilai fitur $i$ yang akan diprediksi</li>
                                    </ul>
                                </div>
                                <div class="p-4 bg-white rounded-lg">
                                    <p class="font-semibold text-gray-800 mb-2">Contoh Perhitungan:</p>
                                    <div class="text-sm text-gray-700">
                                        <p>Misal untuk fitur "Akademik":</p>
                                        <ul class="mt-2 space-y-1">
                                            <li>Kelas Baik: μ = 86.4, σ² = 9.3</li>
                                            <li>Kelas Cukup: μ = 74.2, σ² = 10.2</li>
                                            <li>Kelas Kurang: μ = 58.4, σ² = 6.8</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step-by-step calculation -->
                    <div class="p-6 bg-gray-50 rounded-xl">
                        <h3 class="font-semibold text-gray-800 mb-4">Step-by-Step Perhitungan</h3>
                        
                        <div class="space-y-6">
                            <!-- Step 1 -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                                    <span class="font-bold">1</span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-800 mb-2">Hitung Probabilitas Prior (P(C))</h4>
                                    <div class="code-block text-sm">
                                        P(C) = Jumlah data di kelas C / Total semua data<br><br>
                                        Contoh:<br>
                                        Total data = 15<br>
                                        Data "Baik" = 5 → P(Baik) = 5/15 = 0.3333<br>
                                        Data "Cukup" = 5 → P(Cukup) = 5/15 = 0.3333<br>
                                        Data "Kurang" = 5 → P(Kurang) = 5/15 = 0.3333
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Step 2 -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                                    <span class="font-bold">2</span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-800 mb-2">Hitung Mean (μ) untuk Setiap Kelas</h4>
                                    <div class="code-block text-sm">
                                        // Rumus mean<br>
                                        μ = (x₁ + x₂ + ... + xₙ) / n<br><br>
                                        
                                        // Contoh untuk fitur1 kelas "Baik"<br>
                                        Data: [85, 82, 88, 90, 87]<br>
                                        μ = (85 + 82 + 88 + 90 + 87) / 5<br>
                                        μ = 432 / 5 = 86.4
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Step 3 -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-brown text-white flex items-center justify-center mr-4">
                                    <span class="font-bold">3</span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-800 mb-2">Hitung Variance (σ²) untuk Setiap Kelas</h4>
                                    <div class="code-block text-sm">
                                        // Rumus variance<br>
                                        σ² = Σ(xᵢ - μ)² / (n - 1)<br><br>
                                        
                                        // Contoh untuk fitur1 kelas "Baik"<br>
                                        μ = 86.4<br>
                                        Variance = [(85-86.4)² + (82-86.4)² + (88-86.4)² + (90-86.4)² + (87-86.4)²] / 4<br>
                                        = [1.96 + 19.36 + 2.56 + 12.96 + 0.36] / 4<br>
                                        = 37.2 / 4 = 9.3
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Contoh Perhitungan Lengkap -->
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-brown mb-6 flex items-center">
                    <i class="fas fa-list-ol mr-3"></i> 4. Contoh Perhitungan Lengkap
                </h2>
                
                <div class="p-6 bg-green-50 rounded-xl">
                    <h3 class="font-semibold text-green-800 mb-4">Data Contoh</h3>
                    
                    <div class="overflow-x-auto mb-6">
                        <table class="min-w-full border border-green-200">
                            <thead class="bg-green-100">
                                <tr>
                                    <th class="px-4 py-3 border text-left">Data</th>
                                    <th class="px-4 py-3 border text-left">F1</th>
                                    <th class="px-4 py-3 border text-left">F2</th>
                                    <th class="px-4 py-3 border text-left">F3</th>
                                    <th class="px-4 py-3 border text-left">F4</th>
                                    <th class="px-4 py-3 border text-left">F5</th>
                                    <th class="px-4 py-3 border text-left">Kelas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b">
                                    <td class="px-4 py-3 border font-medium">Training Data (5 contoh)</td>
                                    <td class="px-4 py-3 border">85, 82, 88, 90, 87</td>
                                    <td class="px-4 py-3 border">90, 85, 92, 87, 89</td>
                                    <td class="px-4 py-3 border">88, 90, 85, 91, 86</td>
                                    <td class="px-4 py-3 border">92, 88, 90, 86, 91</td>
                                    <td class="px-4 py-3 border">87, 86, 89, 92, 88</td>
                                    <td class="px-4 py-3 border font-bold text-green-600">Baik</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 border font-medium">Data Test</td>
                                    <td class="px-4 py-3 border"><strong>80</strong></td>
                                    <td class="px-4 py-3 border"><strong>82</strong></td>
                                    <td class="px-4 py-3 border"><strong>78</strong></td>
                                    <td class="px-4 py-3 border"><strong>85</strong></td>
                                    <td class="px-4 py-3 border"><strong>81</strong></td>
                                    <td class="px-4 py-3 border"><strong class="text-brown">?</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <h4 class="font-semibold text-gray-800 mb-3">Parameter yang Sudah Dihitung:</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="p-4 bg-white rounded border">
                            <p class="font-medium text-center mb-2">Kelas Baik</p>
                            <div class="text-sm text-gray-600">
                                <p>Mean: [86.4, 88.6, 88.0, 89.4, 88.4]</p>
                                <p>Variance: [9.3, 6.8, 5.5, 5.3, 4.8]</p>
                            </div>
                        </div>
                        <div class="p-4 bg-white rounded border">
                            <p class="font-medium text-center mb-2">Kelas Cukup</p>
                            <div class="text-sm text-gray-600">
                                <p>Mean: [74.2, 73.2, 72.0, 70.8, 73.0]</p>
                                <p>Variance: [10.2, 9.7, 8.5, 9.3, 5.5]</p>
                            </div>
                        </div>
                        <div class="p-4 bg-white rounded border">
                            <p class="font-medium text-center mb-2">Kelas Kurang</p>
                            <div class="text-sm text-gray-600">
                                <p>Mean: [58.4, 58.8, 59.0, 58.8, 57.6]</p>
                                <p>Variance: [6.8, 7.7, 8.5, 7.7, 5.3]</p>
                            </div>
                        </div>
                    </div>
                    
                    <h4 class="font-semibold text-gray-800 mb-3">Perhitungan Likelihood untuk Fitur 1 (x=80):</h4>
                    <div class="code-block text-sm">
                        // Untuk kelas "Baik": μ=86.4, σ²=9.3<br>
                        P(F1=80|Baik) = (1/√(2π×9.3)) × exp(-(80-86.4)²/(2×9.3))<br>
                        = (1/√(58.44)) × exp(-40.96/18.6)<br>
                        = 0.1308 × exp(-2.202)<br>
                        = 0.1308 × 0.1105 = 0.01445<br><br>
                        
                        // Untuk kelas "Cukup": μ=74.2, σ²=10.2<br>
                        P(F1=80|Cukup) = 0.1251 × exp(-33.64/20.4)<br>
                        = 0.1251 × exp(-1.649)<br>
                        = 0.1251 × 0.1921 = 0.02403<br><br>
                        
                        // Untuk kelas "Kurang": μ=58.4, σ²=6.8<br>
                        P(F1=80|Kurang) = 0.1521 × exp(-466.56/13.6)<br>
                        = 0.1521 × exp(-34.31)<br>
                        = 0.1521 × 3.18e-15 = 4.84e-16
                    </div>
                    
                    <div class="mt-4 p-4 bg-yellow-50 rounded border border-yellow-200">
                        <p class="text-sm text-yellow-700">
                            <i class="fas fa-lightbulb mr-1"></i>
                            <strong>Insight:</strong> Nilai 80 lebih dekat ke mean Cukup (74.2) daripada Baik (86.4), 
                            tapi variance kelas Cukup lebih besar, sehingga probabilitasnya lebih tinggi.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Implementasi dalam Kode -->
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-brown mb-6 flex items-center">
                    <i class="fas fa-code mr-3"></i> 5. Implementasi dalam Kode PHP
                </h2>
                
                <div class="p-6 bg-gray-800 rounded-xl">
                    <h3 class="font-semibold text-white mb-4">Kode Naive Bayes Service</h3>
                    
                    <div class="code-block">
                        <span class="text-purple-300">&lt;?php</span><br><br>
                        
                        <span class="text-blue-300">namespace</span> <span class="text-white">App\Services;</span><br><br>
                        
                        <span class="text-blue-300">class</span> <span class="text-yellow-300">NaiveBayesService</span><br>
                        <span class="text-white">{</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">private</span> <span class="text-white">$means = [];</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">private</span> <span class="text-white">$variances = [];</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">private</span> <span class="text-white">$classProbabilities = [];</span><br><br>
                        
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-green-300">// Hitung Gaussian Probability</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">private function</span> <span class="text-yellow-300">gaussianProbability</span>(<span class="text-white">$x, $mean, $variance</span>)<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">{</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">if</span> (<span class="text-white">$variance == </span><span class="text-orange-300">0</span>) <span class="text-white">{</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">return</span> <span class="text-orange-300">1e-10</span>;<span class="text-green-300"> // Avoid division by zero</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">}</span><br><br>
                        
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-green-300">// Gaussian formula: (1/√(2πσ²)) * exp(-(x-μ)²/(2σ²))</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$exponent = </span><span class="text-yellow-300">exp</span>(<span class="text-white">-</span><span class="text-yellow-300">pow</span>(<span class="text-white">$x - $mean, </span><span class="text-orange-300">2</span>) <span class="text-white">/ (</span><span class="text-orange-300">2</span> <span class="text-white">* $variance));</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$coefficient = </span><span class="text-orange-300">1</span> <span class="text-white">/ </span><span class="text-yellow-300">sqrt</span>(<span class="text-orange-300">2</span> <span class="text-white">* M_PI * $variance);</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">return</span> <span class="text-white">$coefficient * $exponent;</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">}</span><br><br>
                        
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-green-300">// Prediksi kelas untuk data baru</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">public function</span> <span class="text-yellow-300">predict</span>(<span class="text-white">$features</span>)<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">{</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$scores = [];</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">foreach</span> (<span class="text-white">$</span><span class="text-blue-300">this</span><span class="text-white">->classProbabilities as $class => $prior) {</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="green-300">// Mulai dengan log prior probability</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$score = </span><span class="text-yellow-300">log</span>(<span class="text-white">$prior);</span><br><br>
                        
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-green-300">// Tambah log likelihood untuk setiap fitur</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">for</span> (<span class="text-white">$i = </span><span class="text-orange-300">1</span>; <span class="text-white">$i <= </span><span class="text-orange-300">5</span>; <span class="text-white">$i++) {</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$x = $features[</span><span class="text-green-300">"fitur{$i}"</span><span class="text-white">];</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$mean = $</span><span class="text-blue-300">this</span><span class="text-white">->means[$class][</span><span class="text-green-300">"fitur{$i}"</span><span class="text-white">];</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$variance = $</span><span class="text-blue-300">this</span><span class="text-white">->variances[$class][</span><span class="text-green-300">"fitur{$i}"</span><span class="text-white">];</span><br><br>
                        
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-green-300">// Hitung Gaussian probability</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$probability = $</span><span class="text-blue-300">this</span><span class="text-white">-></span><span class="text-yellow-300">gaussianProbability</span>(<span class="text-white">$x, $mean, $variance);</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$score += </span><span class="text-yellow-300">log</span>(<span class="text-white">$probability + </span><span class="text-orange-300">1e-10</span>);<span class="green-300"> // Avoid log(0)</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">}</span><br><br>
                        
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$scores[$class] = $score;</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">}</span><br><br>
                        
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-green-300">// Konversi ke probabilitas menggunakan log-sum-exp trick</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$maxScore = </span><span class="text-yellow-300">max</span>(<span class="text-white">$scores);</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$sumExp = </span><span class="text-orange-300">0</span>;<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">foreach</span> (<span class="text-white">$scores as $class => $score) {</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$scores[$class] = </span><span class="text-yellow-300">exp</span>(<span class="text-white">$score - $maxScore);</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$sumExp += $scores[$class];</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">}</span><br><br>
                        
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-green-300">// Normalisasi ke probabilitas 0-100%</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$probabilities = [];</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">foreach</span> (<span class="text-white">$scores as $class => $value) {</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$probabilities[$class] = </span><span class="text-yellow-300">round</span>(<span class="text-white">($value / $sumExp) * </span><span class="text-orange-300">100</span>, <span class="text-orange-300">2</span>);<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">}</span><br><br>
                        
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-green-300">// Ambil kelas dengan probabilitas tertinggi</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-yellow-300">arsort</span>(<span class="text-white">$probabilities);</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">$predictedClass = </span><span class="text-yellow-300">array_key_first</span>(<span class="text-white">$probabilities);</span><br><br>
                        
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-blue-300">return</span> <span class="text-white">[</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-green-300">'kelas'</span> <span class="text-white">=> $predictedClass,</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-green-300">'probabilitas'</span> <span class="text-white">=> $probabilities[$predictedClass] ?? </span><span class="text-orange-300">0</span>,<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-green-300">'all_probabilities'</span> <span class="text-white">=> $probabilities</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">];</span><br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="text-white">}</span><br>
                        <span class="text-white">}</span>
                    </div>
                </div>
            </section>

            <!-- Visualisasi -->
            <section>
                <h2 class="text-2xl font-bold text-brown mb-6 flex items-center">
                    <i class="fas fa-chart-area mr-3"></i> 6. Visualisasi Distribusi
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-6 bg-white rounded-xl border">
                        <h3 class="font-semibold text-gray-800 mb-4">Distribusi Gaussian untuk 3 Kelas</h3>
                        <div class="text-center">
                            <div class="h-64 flex items-end justify-center space-x-4">
                                <!-- Baik Distribution -->
                                <div class="w-16">
                                    <div class="text-xs text-green-600 mb-1">Baik</div>
                                    <div class="h-48 bg-gradient-to-t from-green-100 to-green-300 rounded-t-lg relative">
                                        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-green-200 to-green-100 rounded-t-lg"></div>
                                        <div class="absolute -bottom-3 left-1/2 transform -translate-x-1/2 w-6 h-6 bg-green-500 rounded-full border-4 border-white"></div>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">μ=86.4</div>
                                </div>
                                
                                <!-- Cukup Distribution -->
                                <div class="w-16">
                                    <div class="text-xs text-yellow-600 mb-1">Cukup</div>
                                    <div class="h-40 bg-gradient-to-t from-yellow-100 to-yellow-300 rounded-t-lg relative">
                                        <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-yellow-200 to-yellow-100 rounded-t-lg"></div>
                                        <div class="absolute -bottom-3 left-1/2 transform -translate-x-1/2 w-6 h-6 bg-yellow-500 rounded-full border-4 border-white"></div>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">μ=74.2</div>
                                </div>
                                
                                <!-- Kurang Distribution -->
                                <div class="w-16">
                                    <div class="text-xs text-red-600 mb-1">Kurang</div>
                                    <div class="h-32 bg-gradient-to-t from-red-100 to-red-300 rounded-t-lg relative">
                                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-red-200 to-red-100 rounded-t-lg"></div>
                                        <div class="absolute -bottom-3 left-1/2 transform -translate-x-1/2 w-6 h-6 bg-red-500 rounded-full border-4 border-white"></div>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">μ=58.4</div>
                                </div>
                            </div>
                            
                            <!-- Data Point -->
                            <div class="mt-8 relative">
                                <div class="h-1 bg-gray-300"></div>
                                <div class="absolute top-0 left-1/4 transform -translate-x-1/2">
                                    <div class="text-xs text-gray-500">50</div>
                                </div>
                                <div class="absolute top-0 left-1/2 transform -translate-x-1/2">
                                    <div class="text-xs text-gray-500">75</div>
                                </div>
                                <div class="absolute top-0 left-3/4 transform -translate-x-1/2">
                                    <div class="text-xs text-gray-500">100</div>
                                </div>
                                
                                <!-- Test Point -->
                                <div class="absolute top-0 left-[45%] transform -translate-x-1/2 -translate-y-2">
                                    <div class="w-4 h-4 bg-brown rounded-full"></div>
                                    <div class="text-xs text-brown mt-1">Test: 80</div>
                                </div>
                            </div>
                            
                            <p class="text-sm text-gray-600 mt-4">
                                <i class="fas fa-info-circle mr-1"></i>
                                Data test (80) berada di antara distribusi Cukup dan Baik, 
                                tapi lebih dekat ke puncak distribusi Cukup.
                            </p>
                        </div>
                    </div>
                    
                    <div class="p-6 bg-white rounded-xl border">
                        <h3 class="font-semibold text-gray-800 mb-4">Kalkulator Interaktif</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Fitur (0-100)</label>
                                <input type="range" min="0" max="100" value="80" 
                                       class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer"
                                       oninput="updateCalculation(this.value)">
                                <div class="flex justify-between text-xs text-gray-500">
                                    <span>0</span>
                                    <span>25</span>
                                    <span>50</span>
                                    <span>75</span>
                                    <span>100</span>
                                </div>
                            </div>
                            
                            <div id="calculationResult" class="p-4 bg-gray-50 rounded-lg">
                                <p class="text-sm text-gray-600">Geser slider untuk melihat perhitungan...</p>
                            </div>
                            
                            <div class="text-xs text-gray-500">
                                <p><strong>Interpretasi:</strong></p>
                                <ul class="mt-1 space-y-1">
                                    <li>• < 65: Cenderung <span class="text-red-600">Kurang</span></li>
                                    <li>• 65-85: Cenderung <span class="text-yellow-600">Cukup</span></li>
                                    <li>• > 85: Cenderung <span class="text-green-600">Baik</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Action Buttons -->
            <div class="mt-10 pt-8 border-t border-gray-200">
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="{{ route('manual.contoh') }}" 
                       class="bg-brown text-white px-6 py-3 rounded-lg font-semibold hover:bg-lightBrown transition-colors">
                        <i class="fas fa-list-alt mr-2"></i>Lihat Contoh Kasus Nyata
                    </a>
                    <a href="{{ route('dashboard') }}" 
                       class="bg-white text-brown border border-brown px-6 py-3 rounded-lg font-semibold hover:bg-cream transition-colors">
                        <i class="fas fa-play mr-2"></i>Coba Prediksi Sekarang
                    </a>
                    <a href="{{ route('manual.penggunaan') }}" 
                       class="bg-white text-brown border border-brown px-6 py-3 rounded-lg font-semibold hover:bg-cream transition-colors">
                        <i class="fas fa-book-open mr-2"></i>Pelajari Cara Penggunaan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Interactive calculator
    function gaussianProbability(x, mean, variance) {
        if (variance === 0) return 1e-10;
        const exponent = Math.exp(-Math.pow(x - mean, 2) / (2 * variance));
        const coefficient = 1 / Math.sqrt(2 * Math.PI * variance);
        return coefficient * exponent;
    }
    
    function updateCalculation(value) {
        const x = parseFloat(value);
        
        // Parameters for each class (simplified for one feature)
        const params = {
            'Baik': { mean: 86.4, variance: 9.3, prior: 0.3333 },
            'Cukup': { mean: 74.2, variance: 10.2, prior: 0.3333 },
            'Kurang': { mean: 58.4, variance: 6.8, prior: 0.3333 }
        };
        
        // Calculate probabilities
        let results = {};
        let total = 0;
        
        for (const [className, param] of Object.entries(params)) {
            const likelihood = gaussianProbability(x, param.mean, param.variance);
            const posterior = param.prior * likelihood;
            results[className] = posterior;
            total += posterior;
        }
        
        // Normalize to percentages
        let html = `<div class="space-y-3">`;
        html += `<p class="font-medium">Nilai Fitur: <span class="text-brown">${x}</span></p>`;
        
        for (const [className, posterior] of Object.entries(results)) {
            const percentage = (posterior / total * 100).toFixed(2);
            let color = 'gray';
            if (className === 'Baik') color = 'green';
            if (className === 'Cukup') color = 'yellow';
            if (className === 'Kurang') color = 'red';
            
            html += `
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-${color}-600 font-medium">${className}</span>
                        <span>${percentage}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-${color}-500 h-2 rounded-full" style="width: ${percentage}%"></div>
                    </div>
                </div>
            `;
        }
        
        // Determine predicted class
        const predictedClass = Object.keys(results).reduce((a, b) => results[a] > results[b] ? a : b);
        const confidence = (results[predictedClass] / total * 100).toFixed(2);
        
        html += `
            <div class="mt-4 p-3 bg-${predictedClass === 'Baik' ? 'green' : predictedClass === 'Cukup' ? 'yellow' : 'red'}-50 rounded border border-${predictedClass === 'Baik' ? 'green' : predictedClass === 'Cukup' ? 'yellow' : 'red'}-200">
                <p class="font-medium text-${predictedClass === 'Baik' ? 'green' : predictedClass === 'Cukup' ? 'yellow' : 'red'}-800">
                    <i class="fas fa-bolt mr-1"></i> Prediksi: ${predictedClass} (${confidence}%)
                </p>
            </div>
        `;
        
        html += `</div>`;
        
        document.getElementById('calculationResult').innerHTML = html;
    }
    
    // Initialize with default value
    document.addEventListener('DOMContentLoaded', () => {
        updateCalculation(80);
        
        // Initialize MathJax
        if (window.MathJax) {
            MathJax.typeset();
        }
    });
</script>
@endpush
@endsection