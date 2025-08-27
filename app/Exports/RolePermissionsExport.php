<?php

namespace App\Exports;

use App\Models\RolePermission;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class RolePermissionsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return RolePermission::with('role')->get();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'الدور',
            'الصلاحية',
            'الوصف',
            'مستوى الأولوية',
            'تاريخ الإنشاء',
            'تاريخ التحديث',
        ];
    }

    public function map($rolePermission): array
    {
        return [
            $rolePermission->id,
            $rolePermission->role->name ?? 'غير محدد',
            $rolePermission->permission,
            $rolePermission->description,
            $rolePermission->priority_level,
            //TODO$rolePermission->created_at->format('Y-m-d H:i'),
            //  $rolePermission->updated_at->format('Y-m-d H:i'),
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
