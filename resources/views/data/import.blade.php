@extends('layouts.app')

@section('title', 'Import Data')
@section('page-title', 'Import Data dari Excel')
@section('page-subtitle', 'Upload file Excel untuk import data')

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
            <h2 class="text-xl font-semibold text-brown">Import Data Excel</h2>
            <p class="text-gray-600 text-sm">Upload file Excel untuk menambahkan banyak data sekaligus</p>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Upload Area -->
                <div>
                    <h3 class="font-semibold text-gray-700 mb-4">Upload File</h3>
                    
                    <form method="POST" action="{{ route('data.import') }}" enctype="multipart/form-data" id="importForm">
                        @csrf
                        
                        <!-- Drag & Drop Area -->
                        <div class="border-3 border-dashed border-gray-300 rounded-2xl p-8 text-center hover:border-brown transition-colors"
                             id="dropArea">
                            <input type="file" name="file" id="fileInput" accept=".xlsx,.xls,.csv"
                                   class="hidden" onchange="handleFileSelect(this.files[0])">
                            
                            <div class="mb-4">
                                <i class="fas fa-file-excel text-4xl text-green-500"></i>
                            </div>
                            
                            <p class="text-gray-600 mb-2">
                                <label for="fileInput" class="text-brown font-semibold cursor-pointer hover:underline">
                                    Klik untuk memilih file
                                </label>
                                atau drag file kesini
                            </p>
                            <p class="text-sm text-gray-500">Format: .xlsx, .xls, .csv (Maks. 2MB)</p>
                        </div>
                        
                        <!-- File Preview -->
                        <div id="filePreview" class="hidden mt-6">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <i class="fas fa-file-excel text-green-500 text-2xl mr-3"></i>
                                        <div>
                                            <p id="fileName" class="font-medium"></p>
                                            <p id="fileSize" class="text-sm text-gray-500"></p>
                                        </div>
                                    </div>
                                    <button type="button" onclick="removeFile()" 
                                            class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Import Options -->
                        <div class="mt-6">
                            <h4 class="font-medium text-gray-700 mb-3">Opsi Import:</h4>
                            <div class="space-y-3">
                                <label class="flex items-center">
                                    <input type="checkbox" name="skip_duplicates" checked
                                           class="h-4 w-4 text-brown rounded focus:ring-brown/50 border-gray-300">
                                    <span class="ml-2 text-gray-700">Lewati data duplikat</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="update_predictions" checked
                                           class="h-4 w-4 text-brown rounded focus:ring-brown/50 border-gray-300">
                                    <span class="ml-2 text-gray-700">Update prediksi setelah import</span>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="mt-8">
                            <button type="submit" id="submitBtn" disabled
                                    class="w-full bg-brown text-white py-3 rounded-lg font-semibold hover:bg-light-brown transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-upload mr-2"></i>Mulai Import
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Instructions -->
                <div>
                    <h3 class="font-semibold text-gray-700 mb-4">Petunjuk Format</h3>
                    
                    <!-- Template Download -->
                    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-download text-blue-500 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-blue-800 mb-2">Download Template</h4>
                                <p class="text-blue-700 text-sm mb-3">
                                    Gunakan template untuk memastikan format file sesuai
                                </p>
                                <a href="{{ route('data.template') }}" 
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-file-download mr-2"></i>Download Template
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Format Table -->
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <div class="bg-gray-50 px-4 py-3 border-b">
                            <h4 class="font-medium text-gray-700">Format Kolom yang Dibutuhkan:</h4>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left border">Kolom</th>
                                        <th class="px-4 py-2 text-left border">Contoh</th>
                                        <th class="px-4 py-2 text-left border">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="px-4 py-2 border font-medium">nama</td>
                                        <td class="px-4 py-2 border">Data 1</td>
                                        <td class="px-4 py-2 border text-gray-600">Wajib</td>
                                    </tr>
                                    @for($i = 1; $i <= 5; $i++)
                                    <tr>
                                        <td class="px-4 py-2 border font-medium">fitur{{ $i }}</td>
                                        <td class="px-4 py-2 border">75.5</td>
                                        <td class="px-4 py-2 border text-gray-600">Wajib, nilai 0-100</td>
                                    </tr>
                                    @endfor
                                    <tr>
                                        <td class="px-4 py-2 border font-medium">kelas_asli</td>
                                        <td class="px-4 py-2 border">Baik</td>
                                        <td class="px-4 py-2 border text-gray-600">Opsional, untuk training</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Notes -->
                    <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-yellow-500 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-yellow-800 mb-2">Catatan Penting:</h4>
                                <ul class="text-yellow-700 text-sm space-y-1">
                                    <li>• File harus memiliki header (nama kolom) pada baris pertama</li>
                                    <li>• Data duplikat berdasarkan nama akan dilewati</li>
                                    <li>• Maksimal 1000 data per import</li>
                                    <li>• Proses import mungkin memerlukan beberapa menit</li>
                                    <li>• Pastikan format data sudah sesuai sebelum upload</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Drag and drop functionality
    const dropArea = document.getElementById('dropArea');
    const fileInput = document.getElementById('fileInput');
    const submitBtn = document.getElementById('submitBtn');
    
    // Prevent default drag behaviors
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    // Highlight drop area when dragging over
    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight() {
        dropArea.classList.add('border-brown', 'bg-cream/20');
    }
    
    function unhighlight() {
        dropArea.classList.remove('border-brown', 'bg-cream/20');
    }
    
    // Handle drop
    dropArea.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        handleFileSelect(files[0]);
    }
    
    // Handle file selection
    function handleFileSelect(file) {
        if (!file) return;
        
        // Validate file type
        const validTypes = [
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/csv'
        ];
        
        if (!validTypes.includes(file.type) && !file.name.match(/\.(xlsx|xls|csv)$/)) {
            alert('File harus berupa Excel (.xlsx, .xls) atau CSV (.csv)');
            return;
        }
        
        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('File terlalu besar. Maksimal 2MB');
            return;
        }
        
        // Show file preview
        document.getElementById('fileName').textContent = file.name;
        document.getElementById('fileSize').textContent = formatFileSize(file.size);
        document.getElementById('filePreview').classList.remove('hidden');
        submitBtn.disabled = false;
    }
    
    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // Remove file
    function removeFile() {
        fileInput.value = '';
        document.getElementById('filePreview').classList.add('hidden');
        submitBtn.disabled = true;
    }
    
    // Form submission
    document.getElementById('importForm').addEventListener('submit', function(e) {
        const file = fileInput.files[0];
        if (!file) {
            e.preventDefault();
            alert('Pilih file terlebih dahulu');
            return;
        }
        
        // Show loading
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
        submitBtn.disabled = true;
    });
    
    // Click drop area to trigger file input
    dropArea.addEventListener('click', () => fileInput.click());
</script>
@endpush
@endsection