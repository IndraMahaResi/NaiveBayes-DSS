@extends('layouts.app')

@section('title', 'Data SPK')
@section('page-title', 'Data SPK')
@section('page-subtitle', 'Manajemen data untuk sistem')

@section('content')
<div class="space-y-6">
    <!-- Header dengan Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Daftar Data</h2>
            <p class="text-gray-600">Total {{ $data->total() }} data ditemukan</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            <!-- Search -->
            <form method="GET" action="{{ route('data.index') }}" class="flex-1 md:flex-none">
                <div class="relative">
                    <input type="text" name="search" placeholder="Cari data..."
                           class="w-full md:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brown/50 focus:border-brown"
                           value="{{ request('search') }}">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </div>
            </form>
            
            <!-- Actions -->
            <div class="flex gap-2">
                <a href="{{ route('data.create') }}" class="btn-primary px-4 py-2 rounded-lg">
                    <i class="fas fa-plus mr-2"></i>Tambah
                </a>
                <a href="{{ route('data.import.form') }}" class="btn-secondary px-4 py-2 rounded-lg">
                    <i class="fas fa-file-import mr-2"></i>Import
                </a>
                <a href="{{ route('data.export') }}" class="btn-secondary px-4 py-2 rounded-lg">
                    <i class="fas fa-file-export mr-2"></i>Export
                </a>
                
                <!-- Dropdown Reset -->
                <div class="relative">
                    <button type="button" id="resetDropdownBtn"
                            class="btn-secondary px-4 py-2 rounded-lg">
                        <i class="fas fa-trash-alt mr-2"></i>Reset
                    </button>
                    <div id="resetDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-10">
                        <form action="{{ route('data.reset') }}" method="POST" onsubmit="return confirmReset('semua data')">
                            @csrf
                            <button type="submit" name="type" value="all" 
                                    class="w-full text-left px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-700 rounded-t-lg">
                                <i class="fas fa-trash mr-2"></i>Reset Semua Data
                            </button>
                        </form>
                        <form action="{{ route('data.reset') }}" method="POST" onsubmit="return confirmReset('data training')">
                            @csrf
                            <button type="submit" name="type" value="training"
                                    class="w-full text-left px-4 py-3 text-gray-700 hover:bg-yellow-50 hover:text-yellow-700">
                                <i class="fas fa-graduation-cap mr-2"></i>Reset Data Training
                            </button>
                        </form>
                        <form action="{{ route('data.reset') }}" method="POST" onsubmit="return confirmReset('data prediksi')">
                            @csrf
                            <button type="submit" name="type" value="prediction"
                                    class="w-full text-left px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 rounded-b-lg">
                                <i class="fas fa-bolt mr-2"></i>Reset Data Prediksi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <div class="flex flex-wrap items-center gap-4">
            <span class="text-gray-700 font-medium">Filter:</span>
            
            <!-- Class Filter -->
            <div class="flex items-center gap-2">
                <label class="text-sm text-gray-600">Kelas:</label>
                <select onchange="window.location.href = this.value" 
                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brown/50 focus:border-brown">
                    <option value="{{ route('data.index', ['search' => request('search')]) }}">Semua</option>
                    @foreach($classes as $class)
                    <option value="{{ route('data.index', ['search' => request('search'), 'kelas' => $class]) }}"
                            {{ request('kelas') == $class ? 'selected' : '' }}>
                        {{ $class }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Sort -->
            <div class="flex items-center gap-2">
                <label class="text-sm text-gray-600">Urutkan:</label>
                <select onchange="sortData(this)" 
                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brown/50 focus:border-brown">
                    <option value="created_at_desc" {{ request('sort') == 'created_at' && request('direction') == 'desc' ? 'selected' : '' }}>
                        Terbaru
                    </option>
                    <option value="created_at_asc" {{ request('sort') == 'created_at' && request('direction') == 'asc' ? 'selected' : '' }}>
                        Terlama
                    </option>
                    <option value="nama_asc" {{ request('sort') == 'nama' && request('direction') == 'asc' ? 'selected' : '' }}>
                        Nama A-Z
                    </option>
                    <option value="nama_desc" {{ request('sort') == 'nama' && request('direction') == 'desc' ? 'selected' : '' }}>
                        Nama Z-A
                    </option>
                    <option value="probabilitas_desc" {{ request('sort') == 'probabilitas' && request('direction') == 'desc' ? 'selected' : '' }}>
                        Probabilitas Tinggi
                    </option>
                </select>
            </div>
            
            <!-- Batch Predict -->
            <form id="batchPredictForm" action="{{ route('data.batch-predict') }}" method="POST" class="ml-auto">
                @csrf
                <input type="hidden" name="data_ids" id="batchDataIds">
                <button type="button" onclick="batchPredict()"
                        class="bg-purple-600 text-white px-4 py-1.5 rounded-lg text-sm hover:bg-purple-700">
                    <i class="fas fa-bolt mr-1"></i>Prediksi Ulang Terpilih
                </button>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-cream/50">
                    <tr>
                        <th class="px-6 py-3 text-left">
                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-brown uppercase tracking-wider">
                            Nama
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-brown uppercase tracking-wider">
                            Fitur
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-brown uppercase tracking-wider">
                            Kelas
                        </th>
                        <th class="px6 py-3 text-left text-xs font-semibold text-brown uppercase tracking-wider">
                            Prediksi
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-brown uppercase tracking-wider">
                            Probabilitas
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-brown uppercase tracking-wider">
                            Tanggal
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-brown uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($data as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <!-- Checkbox -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" name="data_ids[]" value="{{ $item->id }}" 
                                   class="data-checkbox" onchange="updateBatchButton()">
                        </td>
                        
                        <!-- Nama -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-brown/10 flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-brown"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $item->nama }}</div>
                                    <div class="text-sm text-gray-500">ID: {{ $item->id }}</div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Fitur -->
                        <td class="px-6 py-4">
                            <div class="space-y-1">
                                @for($i = 1; $i <= 5; $i++)
                                <div class="flex items-center text-sm">
                                    <span class="w-16 text-gray-500">F{{ $i }}:</span>
                                    <span class="font-medium">{{ number_format($item->{"fitur$i"}, 2) }}</span>
                                </div>
                                @endfor
                            </div>
                        </td>
                        
                        <!-- Kelas Asli -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->kelas_asli)
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-check-circle mr-1"></i>{{ $item->kelas_asli }}
                            </span>
                            @else
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                <i class="fas fa-minus-circle mr-1"></i>Belum ada
                            </span>
                            @endif
                        </td>
                        
                        <!-- Kelas Prediksi -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->kelas_prediksi)
                            @php
                                $colors = [
                                    'Baik' => ['bg' => 'bg-green-100', 'text' => 'text-green-800'],
                                    'Cukup' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800'],
                                    'Kurang' => ['bg' => 'bg-red-100', 'text' => 'text-red-800'],
                                    'Tinggi' => ['bg' => 'bg-green-100', 'text' => 'text-green-800'],
                                    'Rendah' => ['bg' => 'bg-red-100', 'text' => 'text-red-800'],
                                ];
                                $color = $colors[$item->kelas_prediksi] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-800'];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $color['bg'] }} {{ $color['text'] }}">
                                <i class="fas fa-bolt mr-1"></i>{{ $item->kelas_prediksi }}
                            </span>
                            @else
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                <i class="fas fa-question-circle mr-1"></i>Belum diprediksi
                            </span>
                            @endif
                        </td>
                        
                        <!-- Probabilitas -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->probabilitas)
                            <div class="flex items-center">
                                <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                                    <div class="bg-brown h-2 rounded-full" 
                                         style="width: {{ min($item->probabilitas, 100) }}%"></div>
                                </div>
                                <span class="font-medium text-gray-900">{{ $item->probabilitas }}%</span>
                            </div>
                            @else
                            <span class="text-gray-500">-</span>
                            @endif
                        </td>
                        
                        <!-- Tanggal -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->created_at->format('d/m/Y') }}<br>
                            <span class="text-gray-400">{{ $item->created_at->format('H:i') }}</span>
                        </td>
                        
                        <!-- Actions -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('data.show', $item->id) }}" 
                                   class="text-blue-600 hover:text-blue-900" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('data.edit', $item->id) }}" 
                                   class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('data.destroy', $item->id) }}" method="POST" 
                                      class="inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="text-gray-400 mb-3">
                                <i class="fas fa-database text-4xl"></i>
                            </div>
                            <p class="text-gray-500">Belum ada data</p>
                            <a href="{{ route('data.create') }}" class="inline-block mt-4 text-brown hover:underline">
                                <i class="fas fa-plus mr-1"></i>Tambah data pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($data->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $data->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Toggle dropdown reset
    document.getElementById('resetDropdownBtn').addEventListener('click', function(e) {
        e.stopPropagation();
        document.getElementById('resetDropdown').classList.toggle('hidden');
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#resetDropdown') && !e.target.closest('#resetDropdownBtn')) {
            document.getElementById('resetDropdown').classList.add('hidden');
        }
    });
    
    // Confirm reset
    function confirmReset(type) {
        return confirm(`Anda yakin ingin mereset ${type}? Tindakan ini tidak dapat dibatalkan.`);
    }
    
    // Sort data
    function sortData(select) {
        const [field, direction] = select.value.split('_');
        const url = new URL(window.location.href);
        url.searchParams.set('sort', field);
        url.searchParams.set('direction', direction);
        window.location.href = url.toString();
    }
    
    // Select all checkboxes
    function toggleSelectAll() {
        const checkboxes = document.querySelectorAll('.data-checkbox');
        const selectAll = document.getElementById('selectAll');
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        updateBatchButton();
    }
    
    // Update batch predict button
    function updateBatchButton() {
        const checkboxes = document.querySelectorAll('.data-checkbox:checked');
        const batchButton = document.querySelector('#batchPredictForm button');
        if (checkboxes.length > 0) {
            batchButton.disabled = false;
            batchButton.textContent = `Prediksi Ulang (${checkboxes.length})`;
        } else {
            batchButton.disabled = false;
            batchButton.textContent = 'Prediksi Ulang Terpilih';
        }
    }
    
    // Batch predict
    function batchPredict() {
        const checkboxes = document.querySelectorAll('.data-checkbox:checked');
        const ids = Array.from(checkboxes).map(cb => cb.value);
        
        if (ids.length === 0) {
            alert('Pilih data terlebih dahulu!');
            return;
        }
        
        if (!confirm(`Prediksi ulang ${ids.length} data terpilih?`)) {
            return;
        }
        
        document.getElementById('batchDataIds').value = JSON.stringify(ids);
        document.getElementById('batchPredictForm').submit();
    }
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateBatchButton();
    });
</script>
@endpush
@endsection