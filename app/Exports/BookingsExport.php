<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class BookingsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Booking::with(['user', 'station', 'vehicle', 'fuelType', 'period'])->get();
    }

    public function headings(): array
    {
        return [
            'المعرف',
            'المستخدم',
            'المحطة',
            'لوحة المركبة',
            'نوع الوقود',
            'تاريخ الحجز',
            'الحالة',
            'الكمية (لتر)',
            'الإجمالي (ريال يمني)',
            'طريقة الدفع',
            'نوع الحجز',
            'الفترة',
            'تاريخ الإلغاء',
            'تاريخ الإكمال',
            'ملاحظات',
        ];
    }

    public function map($booking): array
    {
        return [
            $booking->id,
            $booking->user->name ?? 'غير محدد',
            $booking->station->name ?? 'غير محدد',
            $booking->vehicle->plate_number ?? 'غير محدد',
            $booking->fuelType->name ?? 'غير محدد',
            $booking->booked_at ? $booking->booked_at->format('Y-m-d H:i') : '',
            match ($booking->status) {
                'Pending' => 'معلق',
                'Confirmed' => 'مؤكد',
                'Completed' => 'مكتمل',
                'Cancelled' => 'ملغي',
                default => $booking->status,
            },
            $booking->fuel_amount,
            $booking->total_price,
            match ($booking->payment_method) {
                'cash' => 'نقداً',
                'credit_card' => 'بطاقة ائتمانية',
                'online' => 'دفع عبر الإنترنت',
                default => $booking->payment_method,
            },
            match ($booking->type) {
                'Direct' => 'مباشر',
                'ForFriend' => 'لصديق',
                'Other' => 'أخرى',
                'Online' => 'عبر الإنترنت',
                default => $booking->type,
            },
            $booking->period->name ?? 'غير محدد',
            $booking->cancellation_date ? $booking->cancellation_date->format('Y-m-d H:i') : '',
            $booking->completion_date ? $booking->completion_date->format('Y-m-d H:i') : '',
            $booking->notes,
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
