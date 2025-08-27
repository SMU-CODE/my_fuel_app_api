<?php

namespace App\Exports;

use App\Models\PricingHistory;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class PricingHistoriesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return PricingHistory::with(['fuelType', 'setter'])->get();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'نوع الوقود',
            'سعر اللتر',
            'تاريخ البدء',
            'تاريخ الانتهاء',
            'محدد السعر',
        ];
    }

    public function map($history): array
    {
        return [
            $history->id,
            $history->fuelType->name ?? 'غير محدد',
            $history->price_per_liter,
            $history->start_date ? $history->start_date->format('Y-m-d H:i') : '',
            $history->end_date ? $history->end_date->format('Y-m-d H:i') : 'مستمر',
            $history->setter->name ?? 'غير محدد',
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
