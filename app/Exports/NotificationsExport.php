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

class NotificationsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Notification::with('user')->get();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'المستخدم',
            'العنوان',
            'الرسالة',
            'النوع',
            'الأولوية',
            'تمت القراءة',
            'تاريخ الإنشاء',
            'تاريخ القراءة',
            'رابط الإجراء',
        ];
    }

    public function map($notification): array
    {
        return [
            $notification->id,
            $notification->user->name ?? 'غير محدد',
            $notification->title,
            $notification->message,
            $notification->type ?? 'لا يوجد',
            $notification->priority,
            $notification->is_read ? 'نعم' : 'لا',
            $notification->created_at->format('Y-m-d H:i'),
            $notification->read_at ? $notification->read_at->format('Y-m-d H:i') : 'لم تقرأ بعد',
            $notification->action_url ?? 'لا يوجد',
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
