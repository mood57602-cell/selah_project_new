<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير المستخدمين</title>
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
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #007bff;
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
            background-color: #007bff;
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
            width: 50%;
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
        .badge-danger {
            background-color: #dc3545;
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
        <h3>تقرير المستخدمين</h3>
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
                <th>إجمالي المستخدمين</th>
                <th>نشط</th>
                <th>غير نشط</th>
                <th>في انتظار المراجعة</th>
            </tr>
            <tr>
                <td>{{ $stats['total'] }}</td>
                <td>{{ $stats['active'] }}</td>
                <td>{{ $stats['inactive'] }}</td>
                <td>{{ $stats['by_status']['قيد_المراجعة'] ?? 0 }}</td>
            </tr>
        </table>
    </div>
    @endif
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>رقم الهاتف</th>
                <th>البريد الإلكتروني</th>
                <th>الدور</th>
                <th>حالة التسجيل</th>
                <th>الحالة</th>
                <th>تاريخ التسجيل</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->full_name }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ $user->email ?? '—' }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    @switch($user->registration_status)
                        @case('موافق') <span class="badge badge-success">موافق</span> @break
                        @case('قيد_المراجعة') <span class="badge badge-warning">قيد المراجعة</span> @break
                        @case('مرفوض') <span class="badge badge-danger">مرفوض</span> @break
                        @default {{ $user->registration_status }}
                    @endswitch
                </td>
                <td>
                    @if($user->is_active)
                        <span class="badge badge-success">نشط</span>
                    @else
                        <span class="badge badge-danger">غير نشط</span>
                    @endif
                </td>
                <td>{{ $user->created_at->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>تم إنشاء هذا التقرير بواسطة نظام {{ config('app.name') }}</p>
    </div>
</body>
</html>