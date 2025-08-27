<?php

namespace App\Exports;

use App\Models\UserVehicle;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class UserVehiclesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return UserVehicle::with(['user', 'vehicle'])->get();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'اسم المستخدم',
            'رقم لوحة المركبة',
            'رمز QR للمركبة',
            'تاريخ الربط',
        ];
    }

    public function map($userVehicle): array
    {
        return [
            $userVehicle->id,
            $userVehicle->user->name ?? 'غير محدد',
            $userVehicle->vehicle->plate_number ?? 'غير محدد',
            $userVehicle->vehicle_qr_code,
            $userVehicle->link_date->format('Y-m-d H:i'),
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
