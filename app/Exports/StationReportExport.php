<?php

namespace App\Exports;

use App\Models\StationDailyInfo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Collection; // تأكد من استيراد Collection

class StationReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $reportData;
    protected $station;
    protected $periodType;

    public function __construct(Collection $reportData, \App\Models\Station $station, string $periodType)
    {
        $this->reportData = $reportData;
        $this->station = $station;
        $this->periodType = $periodType;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(): Collection
    {
        return $this->reportData;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'تاريخ المعلومات',
            'نوع الوقود',
            'الكمية المشحونة (لتر)',
            'الكمية المستلمة (لتر)',
            'الكمية المتبقية (لتر)',
            'الحد الأقصى للحجوزات',
            'ملاحظات',
            'المحطة', // يمكن إضافة معلومات إضافية للمحطة
            'موقع المحطة',
            'نوع التقرير'
        ];
    }

    /**
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        return [
            $row->info_date->format('Y-m-d'),
            $row->fuelType->name ?? 'غير معروف',
            number_format($row->shipped_amount, 2),
            number_format($row->received_amount, 2),
            number_format($row->remaining_amount, 2),
            $row->max_bookings,
            $row->notes ?: 'لا توجد ملاحظات',
            $this->station->name,
            $this->station->location,
            match ($this->periodType) {
                'daily' => 'يومي',
                'monthly' => 'شهري',
                'yearly' => 'سنوي',
                default => 'غير محدد'
            }
        ];
    }
}
