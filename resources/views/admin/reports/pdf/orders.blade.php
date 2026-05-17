<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير الطلبات</title>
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
            border-bottom: 2px solid #ffc107;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #ffc107;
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
            background-color: #ffc107;
            color: #333;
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
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        .badge-info {
            background-color: #17a2b8;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <h3>تقرير الطلبات</h3>
    </div>
    
    <div class="info">
        <p><strong>تاريخ التقرير:</strong> {{ $date_from ?? 'البداية' }} إلى {{ $date_to ?? 'النهاية' }}</p>
        <p><strong>تاريخ الطباعة:</strong> {{ $generated_at }}</p>
    </div>
    
    @if(isset($stats))
    <div class="summary">
        <h4 style="text-align: center;">ملخص مالي</h4>
        <table>
            <tr>
                <th>إجمالي الطلبات</th>
                <th>إجمالي المبيعات</th>
                <th>إجمالي رسوم التوصيل</th>
                <th>الإجمالي الكلي</th>
                <th>متوسط قيمة الطلب</th>
            </tr>
            <tr>
                <td>{{ $stats['total'] }}</td>
                <td>{{ number_format($stats['total_amount'], 2) }} ريال</td>
                <td>{{ number_format($stats['total_delivery_fee'], 2) }} ريال</td>
                <td>{{ number_format($stats['grand_total'], 2) }} ريال</td>
                <td>{{ number_format($stats['avg_order_value'], 2) }} ريال</td>
            </tr>
        </table>
        
        <h4 style="text-align: center; margin-top: 20px;">توزيع الطلبات حسب الحالة</h4>
        <table>
            <tr>
                @foreach($stats['by_status'] as $status => $count)
                    <th>{{ $status }}</th>
                @endforeach
            </tr>
            <tr>
                @foreach($stats['by_status'] as $count)
                    <td>{{ $count }}</td>
                @endforeach
            </tr>
        </table>
    </div>
    @endif
    
    <table>
        <thead>
            <tr>
                <th>رقم الطلب</th>
                <th>المتجر</th>
                <th>العميل</th>
                <th>إجمالي المنتجات</th>
                <th>رسوم التوصيل</th>
                <th>الإجمالي الكلي</th>
                <th>طريقة الدفع</th>
                <th>حالة الطلب</th>
                <th>حالة الدفع</th>
                <th>تاريخ الطلب</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->grocery->store_name ?? '—' }}</td>
                <td>{{ $order->grocery->owner->full_name ?? '—' }}</td>
                <td>{{ number_format($order->total_amount, 2) }}</td>
                <td>{{ number_format($order->delivery_fee, 2) }}</td>
                <td>{{ number_format($order->total_amount + $order->delivery_fee, 2) }}</td>
                <td>{{ $order->paymentMethod->name ?? '—' }}</td>
                <td>
                    @switch($order->status)
                        @case('قيد_الانتظار') <span class="badge badge-warning">قيد الانتظار</span> @break
                        @case('قيد_المعالجة') <span class="badge badge-info">قيد المعالجة</span> @break
                        @case('مكتمل') <span class="badge badge-success">مكتمل</span> @break
                        @case('ملغي') <span class="badge badge-danger">ملغي</span> @break
                        @case('مرفوض') <span class="badge badge-danger">مرفوض</span> @break
                    @endswitch
                </td>
                <td>
                    @switch($order->payment_status)
                        @case('مدفوع') <span class="badge badge-success">مدفوع</span> @break
                        @case('بانتظار_الدفع') <span class="badge badge-warning">بانتظار الدفع</span> @break
                        @case('فشل_الدفع') <span class="badge badge-danger">فشل الدفع</span> @break
                    @endswitch
                </td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>تم إنشاء هذا التقرير بواسطة نظام {{ config('app.name') }}</p>
    </div>
</body>
</html>