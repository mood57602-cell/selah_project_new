<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير المحلات</title>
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
            border-bottom: 2px solid #28a745;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #28a745;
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
            background-color: #28a745;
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
            width: 70%;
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
        .badge-primary {
            background-color: #007bff;
            color: white;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <h3>تقرير المحلات</h3>
    </div>
    
    <div class="info">
        <p><strong>تاريخ التقرير:</strong> {{ $date_from ?? 'البداية' }} إلى {{ $date_to ?? 'النهاية' }}</p>
        <p><strong>تاريخ الطباعة:</strong> {{ $generated_at }}</p>
    </div>
    
    @if(isset($stats))
    <div class="summary">
        <h4 style="text-align: center;">ملخص إحصائي</h4>
        <table>
            <tr>
                <th>إجمالي المحلات</th>
                <th>تجار</th>
                <th>بقالات</th>
                <th>موافق عليها</th>
                <th>في انتظار</th>
            </tr>
            <tr>
                <td>{{ $stats['total'] }}</td>
                <td>{{ $stats['merchants'] }}</td>
                <td>{{ $stats['groceries'] }}</td>
                <td>{{ $stats['approved'] }}</td>
                <td>{{ $stats['pending'] }}</td>
            </tr>
        </table>
        <table style="margin-top: 10px;">
            <tr>
                <th>إجمالي المنتجات</th>
                <th>إجمالي الطلبات</th>
                <th>إجمالي المبيعات</th>
            </tr>
            <tr>
                <td>{{ $stats['total_products'] }}</td>
                <td>{{ $stats['total_orders'] }}</td>
                <td>{{ number_format($stats['total_sales'], 2) }} ريال</td>
            </tr>
        </table>
    </div>
    @endif
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>اسم المحل</th>
                <th>النوع</th>
                <th>المالك</th>
                <th>المنطقة</th>
                <th>عدد المنتجات</th>
                <th>عدد الطلبات</th>
                <th>إجمالي المبيعات</th>
                <th>تاريخ التسجيل</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stores as $store)
            <tr>
                <td>{{ $store->id }}</td>
                <td>{{ $store->store_name }}</td>
                <td>
                    @if($store->store_type == 'تاجر')
                        <span class="badge badge-primary">تاجر</span>
                    @else
                        <span class="badge badge-success">بقالة</span>
                    @endif
                </td>
                <td>{{ $store->owner->full_name ?? '—' }}</td>
                <td>{{ $store->area->name ?? '—' }}</td>
                <td>{{ $store->products_count }}</td>
                <td>{{ $store->orders_count }}</td>
                <td>{{ number_format($store->total_sales, 2) }} ريال</td>
                <td>{{ $store->created_at->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>تم إنشاء هذا التقرير بواسطة نظام {{ config('app.name') }}</p>
    </div>
</body>
</html>