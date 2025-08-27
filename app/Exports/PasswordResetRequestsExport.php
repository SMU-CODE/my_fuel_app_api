<?php

namespace App\Exports;

use App\Models\PasswordResetRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class PasswordResetRequestsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return PasswordResetRequest::all();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'النوع',
            'رمز إعادة التعيين',
            'ينتهي في',
            'استخدم في',
            'المحاولات',
            'عنوان IP',
            'معلومات الجهاز',
            'تاريخ الإنشاء',
            'تاريخ التحديث',
        ];
    }

    public function map($request): array
    {
        return [
            $request->identifier,
            $request->type === 'email' ? 'بريد إلكتروني' : 'هاتف',
            $request->reset_token,
            $request->expires_at ? $request->expires_at->format('Y-m-d H:i') : '',
            $request->used_at ? $request->used_at->format('Y-m-d H:i') : 'لم يستخدم بعد',
            $request->attempts,
            $request->ip_address,
            $request->user_agent,
            $request->created_at->format('Y-m-d H:i'),
            $request->updated_at->format('Y-m-d H:i'),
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
