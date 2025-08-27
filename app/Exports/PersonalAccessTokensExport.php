<?php

namespace App\Exports;

use Laravel\Sanctum\PersonalAccessToken;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class PersonalAccessTokensExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return PersonalAccessToken::all();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'الاسم',
            'النوع المرتبط',
            'معرف المرتبط',
            'الصلاحيات',
            'آخر استخدام',
            'ينتهي في',
            'تاريخ الإنشاء',
            'تاريخ التحديث',
        ];
    }

    public function map($token): array
    {
        return [
            $token->id,
            $token->name,
            $token->tokenable_type,
            $token->tokenable_id,
            $token->abilities,
            $token->last_used_at ? $token->last_used_at->format('Y-m-d H:i') : 'لا يوجد',
            $token->expires_at ? $token->expires_at->format('Y-m-d H:i') : 'لا يوجد',
            $token->created_at->format('Y-m-d H:i'),
            $token->updated_at->format('Y-m-d H:i'),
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
