<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TemplateExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function array(): array
    {
        // Contoh data template
        return [
            ['Contoh Data 1', 75.5, 80.2, 65.3, 70.1, 85.4, 'Baik'],
            ['Contoh Data 2', 60.2, 55.8, 70.9, 65.3, 58.7, 'Cukup'],
            ['Contoh Data 3', 45.3, 50.1, 40.8, 35.6, 48.9, 'Kurang'],
        ];
    }

    public function headings(): array
    {
        return [
            'nama',
            'fitur1',
            'fitur2',
            'fitur3',
            'fitur4',
            'fitur5',
            'kelas_asli'
        ];
    }
}