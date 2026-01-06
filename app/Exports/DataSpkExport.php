<?php

namespace App\Exports;

use App\Models\DataSpk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Auth;

class DataSpkExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    protected $userId;

    public function __construct()
    {
        $this->userId = Auth::id();
    }

    public function collection()
    {
        return DataSpk::where('user_id', $this->userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'NO',
            'NAMA',
            'FITUR 1',
            'FITUR 2',
            'FITUR 3',
            'FITUR 4',
            'FITUR 5',
            'KELAS ASLI',
            'KELAS PREDIKSI',
            'PROBABILITAS (%)',
            'AKURASI',
            'TANGGAL INPUT'
        ];
    }

    public function map($data): array
    {
        $akurasi = '-';
        if ($data->kelas_asli && $data->kelas_prediksi) {
            $akurasi = $data->kelas_asli === $data->kelas_prediksi ? 'BENAR' : 'SALAH';
        }

        return [
            $data->id,
            $data->nama,
            $data->fitur1,
            $data->fitur2,
            $data->fitur3,
            $data->fitur4,
            $data->fitur5,
            $data->kelas_asli ?? '-',
            $data->kelas_prediksi ?? '-',
            $data->probabilitas ?? '0',
            $akurasi,
            $data->created_at->format('d/m/Y H:i')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style untuk header
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 
                          'startColor' => ['rgb' => '8B4513']]
            ],
            
            // Style untuk kolom probabilitas
            'J' => [
                'numberFormat' => [
                    'formatCode' => '0.00%'
                ]
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Auto filter
                $event->sheet->setAutoFilter('A1:K1');
                
                // Border untuk seluruh data
                $lastRow = $event->sheet->getHighestRow();
                $lastColumn = $event->sheet->getHighestColumn();
                
                $event->sheet->getStyle("A1:{$lastColumn}{$lastRow}")
                    ->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['rgb' => '000000'],
                            ],
                        ],
                    ]);
            },
        ];
    }
}