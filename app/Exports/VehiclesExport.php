<?php

namespace App\Exports;

use App\Models\Vehicle;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class VehiclesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Vehicle::with('fuelType')->get();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'رقم اللوحة',
            'اسم المالك',
            'رقم هاتف المالك',
            'النوع',
            'نوع الوقود',
            'رقم المحرك',
            'سنة الموديل',
            'اللون',
            'رمز QR',
            'آخر تعبئة وقود',
            'الحالة',
            'تاريخ الإنشاء',
            'آخر تحديث',
        ];
    }

    public function map($vehicle): array
    {
        return [
            $vehicle->id,
            $vehicle->plate_number,
            $vehicle->owner_name,
            $vehicle->owner_phone,
            $vehicle->type,
            $vehicle->fuelType->name ?? 'غير محدد',
            $vehicle->engine_number,
            $vehicle->model_year,
            $vehicle->color,
            $vehicle->qr_code,
            $vehicle->last_refuel_date ? $vehicle->last_refuel_date->format('Y-m-d') : 'لا يوجد',
            $vehicle->is_active ? 'نشطة' : 'غير نشطة',
            $vehicle->created_at->format('Y-m-d H:i'),
            $vehicle->updated_at->format('Y-m-d H:i'),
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
