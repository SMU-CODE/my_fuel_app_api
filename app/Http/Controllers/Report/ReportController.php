<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ReportRequest;
use App\Http\Traits\ApiResponse;
use App\Models\Station;
use App\Models\StationDailyInfo;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

use App\Exports\StationReportExport;
use Maatwebsite\Excel\Facades\Excel;


class ReportController extends Controller
{
    use ApiResponse;

    // الدالة لتوليد PDF
    public function generateStationPdfReport(ReportRequest $request): StreamedResponse|JsonResponse
    {
        try {
            $validatedData = $request->validated();
            $stationId = $validatedData['station_id'];
            $date = Carbon::parse($validatedData['date']);
            $periodType = $validatedData['period_type'];

            $station = Station::findOrFail($stationId);

            $query = StationDailyInfo::where('station_id', $stationId)
                ->with(['fuelType', 'station']);

            if ($periodType === 'daily') {
                $query->whereDate('info_date', $date->toDateString());
            } elseif ($periodType === 'monthly') {
                $query->whereYear('info_date', $date->year)
                    ->whereMonth('info_date', $date->month);
            } elseif ($periodType === 'yearly') {
                $query->whereYear('info_date', $date->year);
            }

            $reportData = $query->get();

            if ($reportData->isEmpty()) {
                return $this->error('لا توجد بيانات متاحة لهذا التقرير.', Response::HTTP_NOT_FOUND);
            }

            $view = 'reports.station_report';
            $data = [
                'station' => $station,
                'reportData' => $reportData,
                'date' => $date->toDateString(),
                'periodType' => $periodType,
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($view, $data);
            $fileName = "تقرير_المحطة_{$station->name}_{$date->format('Y_m_d')}_{$periodType}.pdf";

            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->output();
            }, $fileName, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
        } catch (\Exception $e) {
            return $this->exceptionError($e, 'حدث خطأ أثناء توليد تقرير PDF أو تنزيله.');
        }
    }


    // توليد Excel
    public function generateStationExcelReport(ReportRequest $request): \Symfony\Component\HttpFoundation\BinaryFileResponse|JsonResponse
    {
        try {
            $validatedData = $request->validated();
            $stationId = $validatedData['station_id'];
            $date = Carbon::parse($validatedData['date']);
            $periodType = $validatedData['period_type'];

            $station = Station::findOrFail($stationId);

            $query = StationDailyInfo::where('station_id', $stationId)
                ->with(['fuelType', 'station']);

            if ($periodType === 'daily') {
                $query->whereDate('info_date', $date->toDateString());
            } elseif ($periodType === 'monthly') {
                $query->whereYear('info_date', $date->year)
                    ->whereMonth('info_date', $date->month);
            } elseif ($periodType === 'yearly') {
                $query->whereYear('info_date', $date->year);
            }

            $reportData = $query->get();

            if ($reportData->isEmpty()) {
                return $this->error('لا توجد بيانات متاحة لهذا التقرير.', Response::HTTP_NOT_FOUND);
            }

            $fileName = "تقرير_المحطة_{$station->name}_{$date->format('Y_m_d')}_{$periodType}.xlsx";

            // استخدام كلاس Export لتوليد وتنزيل ملف Excel
            return Excel::download(new StationReportExport($reportData, $station, $periodType), $fileName);
        } catch (\Exception $e) {
            return $this->exceptionError($e, 'حدث خطأ أثناء توليد تقرير Excel أو تنزيله.');
        }
    }
}
