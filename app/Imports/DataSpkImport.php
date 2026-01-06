<?php

namespace App\Imports;

use App\Models\DataSpk;
use App\Services\NaiveBayesService;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Auth;

class DataSpkImport implements ToModel, WithHeadingRow, WithValidation
{
    private $userId;
    private $naiveBayes;
    private $importedCount = 0;
    private $skippedCount = 0;

    public function __construct()
    {
        $this->userId = Auth::id();
        $this->naiveBayes = new NaiveBayesService();
    }

    public function model(array $row)
    {
        // Mapping kelas dari berbagai format
        $kelasMapping = [
            'LAYAK' => 'Baik',
            'TIDAK_LAYAK' => 'Kurang',
            'TIDAK LAYAK' => 'Kurang',
            'Baik' => 'Baik',
            'Cukup' => 'Cukup',
            'Kurang' => 'Kurang',
            'BAIK' => 'Baik',
            'CUKUP' => 'Cukup',
            'KURANG' => 'Kurang'
        ];

        // Ambil kelas dengan berbagai kemungkinan nama kolom
        $kelasAsli = $row['kelas_asli'] ?? $row['kelas asli'] ?? $row['kelas'] ?? 
                    $row['KELAS_ASLI'] ?? $row['KELAS ASLI'] ?? $row['KELAS'] ?? null;
        
        // Mapping ke format sistem
        $kelasSistem = $kelasMapping[$kelasAsli] ?? $kelasAsli;

        // Ambil nama dengan berbagai kemungkinan nama kolom
        $nama = $row['nama_mahasiswa'] ?? $row['nama mahasiswa'] ?? $row['nama'] ?? 
               $row['NAMA_MAHASISWA'] ?? $row['NAMA MAHASISWA'] ?? $row['NAMA'] ?? 'Unknown';

        // Skip jika nama kosong
        if (empty($nama) || $nama == 'Unknown') {
            $this->skippedCount++;
            return null;
        }

        // Cek duplikasi
        $exists = DataSpk::where('user_id', $this->userId)
            ->where('nama', $nama)
            ->exists();

        if ($exists) {
            $this->skippedCount++;
            return null;
        }

        // Ambil fitur dengan berbagai kemungkinan nama kolom
        $features = [
            'fitur1' => $this->getFeatureValue($row, 'fitur1'),
            'fitur2' => $this->getFeatureValue($row, 'fitur2'),
            'fitur3' => $this->getFeatureValue($row, 'fitur3'),
            'fitur4' => $this->getFeatureValue($row, 'fitur4'),
            'fitur5' => $this->getFeatureValue($row, 'fitur5'),
        ];

        try {
            // Coba prediksi
            $prediction = $this->naiveBayes->predict($features);
            
            $this->importedCount++;
            
            return new DataSpk([
                'user_id' => $this->userId,
                'nama' => $nama,
                'fitur1' => $features['fitur1'],
                'fitur2' => $features['fitur2'],
                'fitur3' => $features['fitur3'],
                'fitur4' => $features['fitur4'],
                'fitur5' => $features['fitur5'],
                'kelas_asli' => $kelasSistem,
                'kelas_prediksi' => $prediction['kelas'] ?? 'Belum diprediksi',
                'probabilitas' => $prediction['probabilitas'] ?? 0,
            ]);
        } catch (\Exception $e) {
            // Jika error prediksi (misal belum ada model), simpan tanpa prediksi
            $this->importedCount++;
            
            return new DataSpk([
                'user_id' => $this->userId,
                'nama' => $nama,
                'fitur1' => $features['fitur1'],
                'fitur2' => $features['fitur2'],
                'fitur3' => $features['fitur3'],
                'fitur4' => $features['fitur4'],
                'fitur5' => $features['fitur5'],
                'kelas_asli' => $kelasSistem,
                'kelas_prediksi' => 'Belum diprediksi',
                'probabilitas' => 0,
            ]);
        }
    }

    // Helper method untuk ambil nilai fitur dengan berbagai format
    private function getFeatureValue($row, $featureName)
    {
        $variations = [
            strtolower($featureName),
            strtoupper($featureName),
            $featureName,
            str_replace('_', ' ', $featureName),
            str_replace(' ', '_', $featureName),
        ];

        foreach ($variations as $variation) {
            if (isset($row[$variation])) {
                $value = $row[$variation];
                // Konversi ke numeric
                if (is_numeric($value)) {
                    return (float) $value;
                }
            }
        }

        return 0; // Default value
    }

    // Validasi data
    public function rules(): array
    {
        return [
            '*.nama' => 'nullable',
            '*.fitur1' => 'nullable|numeric',
            '*.fitur2' => 'nullable|numeric',
            '*.fitur3' => 'nullable|numeric',
            '*.fitur4' => 'nullable|numeric',
            '*.fitur5' => 'nullable|numeric',
        ];
    }

    public function getImportedCount()
    {
        return $this->importedCount;
    }

    public function getSkippedCount()
    {
        return $this->skippedCount;
    }
}