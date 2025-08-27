<?php

namespace App\Exports;

use App\Models\StationDailyInfo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class StationDailyInfosExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return StationDailyInfo::with(['station', 'fuelType'])->get();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'المحطة',
            'نوع الوقود',
            'تاريخ المعلومات',
            'الحد الأقصى للحجوزات',
            'الكمية المشحونة (لتر)',
            'الكمية المستلمة (لتر)',
            'الكمية المتبقية (لتر)',
            'الشحنات المتوقعة (لتر)',
            'الحالة',
            'آخر تحديث',
        ];
    }

    public function map($info): array
    {
        return [
            $info->id,
            $info->station->name ?? 'غير محدد',
            $info->fuelType->name ?? 'غير محدد',
            $info->info_date ? $info->info_date->format('Y-m-d') : '',
            $info->max_bookings,
            $info->shipped_amount,
            $info->received_amount,
            $info->remaining_amount,
            $info->expected_shipment,
            $info->status === '1' ? 'نشط' : 'غير نشط',
            $info->updated_at ? $info->updated_at->format('Y-m-d H:i') : '',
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
