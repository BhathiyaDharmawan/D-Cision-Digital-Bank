<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PerbandinganExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data);
    }

    public function headings(): array
    {
        return [
            'Nama Bank Digital',
            'Skor TOPSIS',
            'Peringkat TOPSIS',
            'Skor MARCOS',
            'Peringkat MARCOS',
            'Selisih Posisi'
        ];
    }

    public function map($row): array
    {
        return [
            $row['nama_bank'],
            number_format($row['skor_topsis'], 4),
            $row['rank_topsis'],
            number_format($row['skor_marcos'], 4),
            $row['rank_marcos'],
            $row['selisih'] == 0 ? 'Konsisten' : $row['selisih'] . ' Posisi'
        ];
    }
}