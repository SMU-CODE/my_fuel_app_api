<?php

namespace App\Exports;

use App\Models\FuelType;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class FuelTypesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return FuelType::all();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'الاسم',
            'السعر لكل لتر',
            'العملة',
            'نشط',
            'تاريخ الإنشاء',
            'تاريخ التحديث',
        ];
    }

    public function map($fuelType): array
    {
        return [
            $fuelType->id,
            $fuelType->name,
            $fuelType->price_per_liter,
            $fuelType->currency,
            $fuelType->is_active ? 'نعم' : 'لا',
            $fuelType->created_at->format('Y-m-d H:i'),
            $fuelType->updated_at->format('Y-m-d H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle(1)->getFont()->setBold(true);
        $sheet->getStyle(1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle(1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFA0A0A0');

        foreach ($sheet->getColumnIterator() as $column) {
            $sheet->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
        }
    }
}
