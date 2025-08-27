<?php

namespace App\Exports;

use App\Models;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class AuditLogsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return AuditLog::with('user')->get();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'المستخدم',
            'الحدث',
            'الكيان',
            'معرف الكيان',
            'القيم القديمة',
            'القيم الجديدة',
            'عنوان IP',
            'وكيل المستخدم',
            'تاريخ الإنشاء',
        ];
    }

    public function map($log): array
    {
        return [
            $log->id,
            $log->user->name ?? 'غير معروف',
            $log->event,
            $log->entity,
            $log->entity_id,
            json_encode($log->old_values, JSON_UNESCAPED_UNICODE),
            json_encode($log->new_values, JSON_UNESCAPED_UNICODE),
            $log->ip_address,
            $log->user_agent,
            $log->created_at->format('Y-m-d H:i:s'),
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
