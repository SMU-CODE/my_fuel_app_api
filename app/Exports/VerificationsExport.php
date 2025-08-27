<?php

namespace App\Exports;

use App\Models\Verification;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class VerificationsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Verification::all();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'النوع',
            'المعرف (البريد الإلكتروني أو رقم الهاتف)',
            'الرمز',
            'الرمز المميز',
            'القناة',
            'عدد المحاولات',
            'وقت التحقق',
            'ينتهي في',
            'عنوان IP',
            'معلومات الجهاز',
            'تاريخ الإنشاء',
            'تاريخ آخر تحديث',
        ];
    }

    public function map($verification): array
    {
        return [
            $verification->id,
            $verification->type,
            $verification->identifier,
            $verification->code,
            $verification->token,
            $verification->channel,
            $verification->attempts,
            $verification->verified_at ? $verification->verified_at->format('Y-m-d H:i') : 'لم يتم التحقق',
            $verification->expires_at->format('Y-m-d H:i'),
            $verification->ip_address,
            $verification->user_agent,
            $verification->created_at->format('Y-m-d H:i'),
            $verification->updated_at->format('Y-m-d H:i'),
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
