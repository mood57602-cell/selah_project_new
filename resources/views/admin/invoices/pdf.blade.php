<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة #{{ $invoice->id }}</title>
    @php
        use App\Models\SystemSetting;
    @endphp
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', 'Tajawal', 'Segoe UI', system-ui, sans-serif;
            background: #ffffff;
            padding: 20px;
            color: #1e293b;
            font-size: 12px;
            line-height: 1.5;
        }

        /* Invoice Container */
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }

        /* Watermark */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 60px;
            color: rgba(16, 185, 129, 0.08);
            font-weight: bold;
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
            font-family: 'DejaVu Sans', sans-serif;
        }

        /* Header Section */
        .invoice-header {
            padding: 20px 25px 10px 25px;
            border-bottom: 2px solid #10b981;
            position: relative;
            z-index: 1;
            background: white;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 10px;
        }

        .logo {
            max-width: 80px;
            max-height: 80px;
            margin: 0 auto;
        }

        .logo-placeholder {
            width: 70px;
            height: 70px;
            margin: 0 auto;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            font-weight: bold;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #10b981;
            margin-top: 8px;
        }

        .company-info {
            font-size: 10px;
            color: #64748b;
            margin-top: 5px;
            text-align: center;
        }

        /* Title Section */
        .title-section {
            text-align: center;
            margin: 15px 0;
            position: relative;
            z-index: 1;
        }

        .invoice-title {
            font-size: 22px;
            font-weight: bold;
            color: #1e293b;
            letter-spacing: 1px;
        }

        .invoice-subtitle {
            font-size: 11px;
            color: #64748b;
            margin-top: 5px;
        }

        .invoice-status {
            display: inline-block;
            background: #10b981;
            color: white;
            padding: 4px 15px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: bold;
            margin-top: 8px;
        }

        /* Info Grid */
        .info-grid {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 15px 25px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            gap: 15px;
            position: relative;
            z-index: 1;
        }

        .info-box {
            flex: 1;
            min-width: 180px;
        }

        .info-label {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 13px;
            font-weight: bold;
            color: #1e293b;
        }

        .info-value a {
            color: #10b981;
            text-decoration: none;
        }

        /* Reference Line */
        .reference-line {
            padding: 10px 25px;
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
            color: #475569;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        /* Parties Section */
        .parties-section {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 20px 25px;
            gap: 20px;
            border-bottom: 1px solid #e2e8f0;
            position: relative;
            z-index: 1;
        }

        .party-card {
            flex: 1;
            min-width: 200px;
        }

        .party-title {
            font-size: 12px;
            font-weight: bold;
            color: #10b981;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
        }

        .party-name {
            font-size: 13px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .party-detail {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 3px;
        }

        /* Products Table */
        .products-section {
            padding: 15px 25px;
            position: relative;
            z-index: 1;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .products-table th {
            background: #f1f5f9;
            padding: 10px 8px;
            text-align: center;
            font-size: 10px;
            font-weight: bold;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .products-table td {
            padding: 8px;
            text-align: center;
            font-size: 11px;
            border: 1px solid #e2e8f0;
            color: #334155;
        }

        .products-table tbody tr:hover td {
            background: #f8fafc;
        }

        /* Totals Section */
        .totals-section {
            display: flex;
            justify-content: flex-end;
            padding: 15px 25px;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            position: relative;
            z-index: 1;
        }

        .totals-box {
            width: 260px;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 11px;
        }

        .totals-row.total {
            border-top: 1px solid #e2e8f0;
            margin-top: 5px;
            padding-top: 10px;
            font-weight: bold;
            font-size: 14px;
            color: #10b981;
        }

        /* Footer */
        .invoice-footer {
            padding: 20px 25px 15px 25px;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            position: relative;
            z-index: 1;
            background: white;
        }

        .stamp-section {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px dashed #cbd5e1;
            font-size: 10px;
            color: #475569;
        }

        /* RTL Specific */
        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        /* Print */
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .invoice-container {
                margin: 0;
                border: none;
            }
            .watermark {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            .invoice-status {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Watermark -->
        <div class="watermark">فاتورة مدفوعة</div>

        <!-- Header -->
        <div class="invoice-header">
            <div class="logo-section">
                @php
                    $logoPath = public_path('images/logo.png');
                    $logoExists = file_exists($logoPath);
                @endphp
                @if($logoExists)
                    <img src="{{ public_path('images/logo.png') }}" class="logo" alt="{{ config('app.name') }}">
                @else
                    <div class="logo-placeholder">
                        <span>ص</span>
                    </div>
                @endif
                <div class="company-name">{{ config('app.name', 'وصلة') }}</div>
                <div class="company-info">
                    {{ SystemSetting::getValue('address', 'صنعاء، اليمن') }} |
                    <span dir="ltr">{{ SystemSetting::getValue('phone', '+967 778 470 907') }}</span>
                </div>
            </div>
        </div>

        <!-- Title -->
        <div class="title-section">
            <div class="invoice-title">فاتورة إلكترونية رسمية</div>
            <div class="invoice-subtitle">نظام واصل - فاتورة إلكترونية رسمية لا تحتاج إلى توقيع أو ختم</div>
            @if($invoice->invoice_status == 'مدفوعة')
                <div class="invoice-status">فاتورة مدفوعة</div>
            @elseif($invoice->invoice_status == 'مرسلة')
                <div class="invoice-status" style="background: #0ea5e9;">فاتورة مرسلة</div>
            @else
                <div class="invoice-status" style="background: #f59e0b;">فاتورة بانتظار الدفع</div>
            @endif
        </div>

        <!-- Info Grid -->
        <div class="info-grid">
            <div class="info-box">
                <div class="info-label">رقم الطلب</div>
                <div class="info-value">#{{ $invoice->order_id ?? '—' }}</div>
            </div>
            <div class="info-box">
                <div class="info-label">رقم الفاتورة</div>
                <div class="info-value">#{{ $invoice->id }}</div>
            </div>
            <div class="info-box">
                <div class="info-label">تاريخ الفاتورة</div>
                <div class="info-value">{{ $invoice->created_at->format('d/m/Y') }}</div>
            </div>
            <div class="info-box">
                <div class="info-label">وقت الفاتورة</div>
                <div class="info-value">{{ $invoice->created_at->format('H:i') }}</div>
            </div>
        </div>

        <!-- Reference -->
        <div class="reference-line">
            المرجع: ORD-{{ $invoice->order_id ?? '0' }}-STORE-{{ $invoice->customer_store_id ?? '0' }} | تاريخ الطباعة: {{ now()->format('Y/m/d H:i') }}
        </div>

        <!-- Parties -->
        <div class="parties-section">
            <div class="party-card">
                <div class="party-title">بيانات التاجر</div>
                @if($invoice->merchant)
                    <div class="party-name">{{ $invoice->merchant->store_name ?? '—' }}</div>
                    <div class="party-detail">📍 {{ $invoice->merchant->address ?? '—' }}</div>
                    <div class="party-detail">📞 <span dir="ltr">{{ $invoice->merchant->owner->phone ?? '—' }}</span></div>
                @else
                    <div class="party-name">{{ config('app.name') }}</div>
                    <div class="party-detail">📍 {{ SystemSetting::getValue('address', 'صنعاء، اليمن') }}</div>
                    <div class="party-detail">📞 <span dir="ltr">{{ SystemSetting::getValue('phone', '+967 778 470 907') }}</span></div>
                @endif
            </div>
            <div class="party-card">
                <div class="party-title">بيانات العميل</div>
                @if($invoice->customer)
                    <div class="party-name">{{ $invoice->customer->store_name ?? '—' }}</div>
                    <div class="party-detail">👤 {{ $invoice->customer->owner->full_name ?? '—' }}</div>
                    <div class="party-detail">📞 <span dir="ltr">{{ $invoice->customer->owner->phone ?? '—' }}</span></div>
                @else
                    <div class="party-name">—</div>
                @endif
            </div>
            <div class="party-card">
                <div class="party-title">طريقة الدفع</div>
                <div class="party-name">{{ $invoice->order->paymentMethod->name ?? 'دين' }}</div>
                <div class="party-detail">حالة الدفع: 
                    @if($invoice->order->payment_status == 'مدفوع')
                        <span style="color: #10b981;">مدفوع</span>
                    @else
                        <span style="color: #f59e0b;">بانتظار الدفع</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="products-section">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>المنتج</th>
                        <th>الوحدة</th>
                        <th>الكمية</th>
                        <th>سعر الوحدة</th>
                        <th>الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->order->orderDetails ?? [] as $index => $detail)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="text-align: right;">{{ $detail->product->name ?? 'منتج' }}</td>
                        <td>{{ $detail->product->unit_type ?? 'وحدة' }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>{{ number_format($detail->price_at_time, 2) }} ر.ي</td>
                        <td>{{ number_format($detail->subtotal, 2) }} ر.ي</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="totals-section">
            <div class="totals-box">
                <div class="totals-row">
                    <span>المجموع الفرعي</span>
                    <span>{{ number_format($invoice->order->total_amount ?? 0, 2) }} ر.ي</span>
                </div>
                <div class="totals-row">
                    <span>رسوم التوصيل</span>
                    <span>{{ number_format($invoice->order->delivery_fee ?? 0, 2) }} ر.ي</span>
                </div>
                <div class="totals-row total">
                    <span>الإجمالي</span>
                    <span>{{ number_format($invoice->total_amount, 2) }} ر.ي</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="invoice-footer">
            <div>هذه فاتورة إلكترونية رسمية صادرة من نظام واصل — لا تحتاج إلى توقيع أو ختم</div>
            <div class="stamp-section">
                @if($invoice->invoice_status == 'مدفوعة')
                    ✓ تم دفع الفاتورة بالكامل
                @elseif($invoice->invoice_status == 'مرسلة')
                    ✉ تم إرسال الفاتورة للعميل
                @else
                    ⏳ بانتظار تأكيد الدفع
                @endif
                &nbsp;|&nbsp;
                © {{ date('Y') }} {{ config('app.name') }}
            </div>
        </div>
    </div>
</body>
</html>