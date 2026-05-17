<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير التوصيل</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #17a2b8;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #17a2b8;
            margin: 0;
            font-size: 24px;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 18px;
        }
        .info {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th {
            background-color: #17a2b8;
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 12px;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #e9ecef;
            border-radius: 5px;
        }
        .summary table {
            width: 80%;
            margin: 0 auto;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #777;
        }
        .badge {
            display: inline-block;
            padding: 3px 7px;
            border-radius: 3px;
            font-size: 10px;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }
        .badge-info {
            background-color: #17a2b8;
            color: white;
        }
        .badge-primary {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <h3>تقرير أداء التوصيل</h3>
    </div>
    
    <div class="info">
        <p><strong>تاريخ التقرير:</strong> {{ $date_from ?? 'البداية' }} إلى {{ $date_to ?? 'النهاية' }}</p>
        <p><strong>تاريخ الطباعة:</strong> {{ $generated_at }}</p>
    </div>
    
    @if(isset($stats))
    <div class="summary">
        <h4 style="text-align: center;">ملخص أداء التوصيل</h4>
        <table>
            <tr>
                <th>إجمالي التوصيلات</th>
                <th>بانتظار</th>
                <th>تم الاستلام</th>
                <th>في الطريق</th>
                <th>تم التسليم</th>
                <th>نسبة الإنجاز</th>
            </tr>
            <tr>
                <td>{{ $stats['total'] }}</td>
                <td>{{ $stats['pending'] }}</td>
                <td>{{ $stats['picked_up'] }}</td>
                <td>{{ $stats['on_way'] }}</td>
                <td>{{ $stats['delivered'] }}</td>
                <td>
                    @if($stats['total'] > 0)
                        {{ round(($stats['delivered'] / $stats['total']) * 100, 2) }}%
                    @else
                        0%
                    @endif
                </td>
            </tr>
        </table>
        
        <p style="text-align: center; margin-top: 10px;">
            <strong>متوسط وقت التوصيل:</strong>
            @if($stats['avg_delivery_time'] > 0)
                @php
                    $hours = floor($stats['avg_delivery_time'] / 60);
                    $minutes = $stats['avg_delivery_time'] % 60;
                @endphp
                {{ $hours > 0 ? $hours . ' ساعة ' : '' }}{{ $minutes }} دقيقة
            @else
                —
            @endif
        </p>
    </div>
    
    <h4 style="margin-top: 30px;">أداء مندوبي التوصيل</h4>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>اسم المندوب</th>
                <th>رقم الهاتف</th>
                <th>عدد التوصيلات</th>
                <th>تم التسليم</th>
                <th>نسبة الإنجاز</th>
                <th>متوسط الوقت</th>
            </tr>
        </thead>
        <tbody>
            @foreach($performanceByMan as $index => $man)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $man['name'] }}</td>
                <td>{{ $man['phone'] ?? '—' }}</td>
                <td>{{ $man['total'] }}</td>
                <td>{{ $man['delivered'] ?? 0 }}</td>
                <td>
                    @if($man['total'] > 0)
                        {{ round(($man['delivered'] / $man['total']) * 100, 2) }}%
                    @else
                        0%
                    @endif
                </td>
                <td>
                    @if($man['avg_time'] > 0)
                        @php
                            $hours = floor($man['avg_time'] / 60);
                            $minutes = $man['avg_time'] % 60;
                        @endphp
                        {{ $hours > 0 ? $hours . ' ساعة ' : '' }}{{ $minutes }} دقيقة
                    @else
                        —
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
    
    <div class="footer">
        <p>تم إنشاء هذا التقرير بواسطة نظام {{ config('app.name') }}</p>
    </div>
</body>
</html>