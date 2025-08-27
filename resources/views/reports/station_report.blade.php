<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>تقرير المحطة</title>
    <style>
        /* تعريف الخط العربي */
        @font-face {
            font-family: 'NotoSansArabic';
            /* هذا هو الاسم الذي ستستخدمه في font-family */
            src: url('{{ public_path('fonts/arabic/NotoSansArabic-Regular.ttf') }}') format('truetype');
            font-weight: normal;
            /* للوزن العادي */
            font-style: normal;
        }

        @font-face {
            font-family: 'NotoSansArabic';
            src: url('{{ public_path('fonts/arabic/NotoSansArabic-Bold.ttf') }}') format('truetype');
            font-weight: bold;
            /* للوزن العريض */
            font-style: normal;
        }

        body {
            font-family: 'NotoSansArabic', sans-serif;
            /* استخدم الاسم الذي عرفته هنا */
            direction: rtl;
            /* للغة العربية */
            text-align: right;
            margin: 20px;
            color: #333;
            line-height: 1.6;
        }

        h1,
        h2 {
            color: #0056b3;
            border-bottom: 2px solid #0056b3;
            padding-bottom: 5px;
            margin-top: 30px;
            text-align: center;
            /* توسيط العناوين */
        }

        .header-info p {
            margin: 5px 0;
            font-size: 1.1em;
            color: #555;
        }

        .header-info strong {
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            border: 1px solid #cceeff;
            /* حدود أفتح */
            padding: 12px 15px;
            text-align: right;
            /* محاذاة النص لليمين */
        }

        th {
            background-color: #e6f7ff;
            /* خلفية أفتح لرؤوس الجدول */
            color: #0056b3;
            font-weight: bold;
            text-transform: uppercase;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
            /* تظليل للصفوف الزوجية */
        }

        tbody tr:hover {
            background-color: #e0f2f7;
            /* تأثير عند تمرير الفأرة (قد لا يظهر في PDF) */
        }

        .no-data {
            text-align: center;
            font-size: 1.2em;
            color: #777;
            margin-top: 20px;
            padding: 20px;
            border: 1px dashed #ccc;
            background-color: #f5f5f5;
        }
    </style>
</head>

<body>
    <h1>تقرير بيانات المحطة</h1>

    <div class="header-info">
        <p><strong>اسم المحطة:</strong> {{ $station->name }}</p>
        <p><strong>الموقع:</strong> {{ $station->location }}</p>
        <p><strong>التاريخ المحدد:</strong> {{ \Carbon\Carbon::parse($date)->format('Y/m/d') }}</p>
        <p><strong>نوع التقرير:</strong>
            @if ($periodType == 'daily')
                تقرير يومي
            @elseif($periodType == 'monthly')
                تقرير شهري
            @elseif($periodType == 'yearly')
                تقرير سنوي
            @endif
        </p>
    </div>

    <h2>تفاصيل البيانات اليومية</h2>

    @if ($reportData->isEmpty())
        <div class="no-data">
            لا توجد بيانات متاحة لعرضها في هذا التقرير.
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>تاريخ المعلومات</th>
                    <th>نوع الوقود</th>
                    <th>الكمية المشحونة (لتر)</th>
                    <th>الكمية المستلمة (لتر)</th>
                    <th>الكمية المتبقية (لتر)</th>
                    <th>إجمالي الحجوزات</th>
                    <th>ملاحظات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reportData as $item)
                    <tr>
                        <td>{{ $item->info_date->format('Y-m-d') }}</td>
                        <td>{{ $item->fuelType->name ?? 'غير معروف' }}</td>
                        <td>{{ number_format($item->shipped_amount, 2) }}</td>
                        <td>{{ number_format($item->received_amount, 2) }}</td>
                        <td>{{ number_format($item->remaining_amount, 2) }}</td>
                        <td>{{ $item->max_bookings }}</td>
                        <td>{{ $item->notes ?: 'لا توجد ملاحظات' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>

</html>
