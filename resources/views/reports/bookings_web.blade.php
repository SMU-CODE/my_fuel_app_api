<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير الحجوزات</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #0056b3;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: right;
        }

        th {
            background-color: #f2f2f2;
            color: #555;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            font-size: 1.1em;
            color: #666;
        }

        .totals {
            text-align: left;
            margin-top: 20px;
            font-weight: bold;
        }

        .totals p {
            margin: 5px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>تقرير الحجوزات</h1>

        @if ($bookings->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th>معرف الحجز</th>
                        <th>المستخدم</th>
                        <th>المحطة</th>
                        <th>نوع الوقود</th>
                        <th>المبلغ</th>
                        <th>الكمية (لتر)</th>
                        <th>الحالة</th>
                        <th>تاريخ الحجز</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>{{ $booking->user->name ?? 'غير معروف' }}</td>
                            <td>{{ $booking->station->name ?? 'غير معروف' }}</td>
                            <td>{{ $booking->fuelType->name ?? 'غير معروف' }}</td>
                            <td>{{ number_format($booking->total_price, 2) }}</td>
                            <td>{{ number_format($booking->fuel_amount, 2) }}</td>
                            <td>{{ $booking->status }}</td>
                            {{-- HERE IS THE FIX: Changed $booking->booking_date to $booking->booked_at --}}
                            <td>{{ $booking->booked_at ? \Carbon\Carbon::parse($booking->booked_at)->format('Y-m-d H:i') : '' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="totals">
                <p>إجمالي الحجوزات: {{ $bookings->count() }}</p>
                <p>إجمالي كمية الوقود: {{ number_format($bookings->sum('fuel_amount'), 2) }} لتر</p>
                <p>إجمالي الإيرادات: {{ number_format($bookings->sum('total_price'), 2) }}</p>
            </div>
        @else
            <p class="no-data">لا توجد بيانات حجوزات لعرضها بناءً على المعايير المحددة.</p>
        @endif
    </div>
</body>

</html>
