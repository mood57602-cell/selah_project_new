@extends('admin.layouts.master')

@section('title', 'تفاصيل الفاتورة')
@section('page-title', 'تفاصيل الفاتورة #' . $invoice->id)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.invoices.download', $invoice->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300" target="_blank">
        <i class="fas fa-download"></i>
        تحميل PDF
    </a>
    <a href="{{ route('admin.invoices.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Invoice Info Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-file-invoice"></i>
                    معلومات الفاتورة
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">رقم الفاتورة</span>
                    <span class="font-semibold text-primary-600">#{{ $invoice->id }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">نوع الفاتورة</span>
                    @if($invoice->invoice_type == 'master')
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-purple-100 text-purple-700">
                            <i class="fas fa-star"></i> رئيسية
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-sky-100 text-sky-700">
                            <i class="fas fa-tag"></i> تاجر
                        </span>
                    @endif
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">حالة الفاتورة</span>
                    @php
                        $invoiceStatusColors = [
                            'بانتظار' => 'bg-amber-100 text-amber-700',
                            'مرسلة' => 'bg-sky-100 text-sky-700',
                            'مدفوعة' => 'bg-emerald-100 text-emerald-700',
                        ];
                    @endphp
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $invoiceStatusColors[$invoice->invoice_status] ?? 'bg-secondary-100' }}">
                        @if($invoice->invoice_status == 'بانتظار')
                            <i class="fas fa-clock"></i> بانتظار الدفع
                        @elseif($invoice->invoice_status == 'مرسلة')
                            <i class="fas fa-paper-plane"></i> مرسلة
                        @else
                            <i class="fas fa-check-circle"></i> مدفوعة
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">رقم الطلب</span>
                    <a href="{{ route('admin.orders.show', $invoice->order_id) }}" class="text-primary-600 hover:text-primary-700">
                        #{{ $invoice->order_id }}
                    </a>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">التاجر</span>
                    @if($invoice->merchant)
                        <a href="{{ route('admin.stores.show', $invoice->merchant->id) }}" class="text-primary-600 hover:text-primary-700">
                            {{ $invoice->merchant->store_name }}
                        </a>
                    @else
                        <span class="text-secondary-400">—</span>
                    @endif
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">العميل</span>
                    @if($invoice->customer)
                        <a href="{{ route('admin.stores.show', $invoice->customer->id) }}" class="text-primary-600 hover:text-primary-700">
                            {{ $invoice->customer->store_name }}
                        </a>
                    @else
                        <span class="text-secondary-400">—</span>
                    @endif
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">تاريخ الإنشاء</span>
                    <span class="text-secondary-600">{{ $invoice->created_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Payment Summary Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-pie"></i>
                    ملخص المدفوعات
                </h5>
            </div>
            <div class="p-5">
                <canvas id="paymentChart" height="200" class="mb-4"></canvas>
                <div class="space-y-3 mt-4">
                    <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                        <span class="text-secondary-500">إجمالي الفاتورة</span>
                        <span class="font-bold text-secondary-800">{{ number_format($invoice->total_amount, 2) }} ريال</span>
                    </div>
                    <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                        <span class="text-secondary-500">المدفوع</span>
                        <span class="font-bold text-emerald-600">{{ number_format($paidAmount, 2) }} ريال</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-secondary-500">المتبقي</span>
                        <span class="font-bold text-rose-600">{{ number_format($remainingAmount, 2) }} ريال</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Details -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-info-500 to-info-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-shopping-cart"></i>
                    تفاصيل الطلب
                </h5>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px]">
                    <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr class="text-right">
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المنتج</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المحل</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الكمية</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">السعر</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->order->orderDetails as $detail)
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.products.show', $detail->product_id) }}" class="text-primary-600 hover:text-primary-700">
                                    {{ $detail->product->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.stores.show', $detail->store_id) }}" class="text-secondary-700 hover:text-primary-600">
                                    {{ $detail->store->store_name }}
                                </a>
                            </tr>
                            <td class="px-4 py-3 text-secondary-800">{{ $detail->quantity }}</td>
                            <td class="px-4 py-3 text-secondary-600">{{ number_format($detail->price_at_time, 2) }} ريال</span></td>
                            <td class="px-4 py-3 font-semibold text-primary-600">{{ number_format($detail->subtotal, 2) }} ريال</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr>
                            <th colspan="4" class="px-4 py-3 text-left text-sm text-secondary-600">إجمالي المنتجات</th>
                            <td class="px-4 py-3 font-bold text-secondary-800">{{ number_format($invoice->order->total_amount, 2) }} ريال</span></td>
                        </tr>
                        <tr>
                            <th colspan="4" class="px-4 py-3 text-left text-sm text-secondary-600">رسوم التوصيل</th>
                            <td class="px-4 py-3 font-bold text-secondary-800">{{ number_format($invoice->order->delivery_fee, 2) }} ريال</span></td>
                        </tr>
                        <tr class="bg-primary-50 dark:bg-primary-900/20">
                            <th colspan="4" class="px-4 py-3 text-left text-sm font-bold text-primary-700">الإجمالي الكلي</th>
                            <td class="px-4 py-3 font-bold text-primary-700 text-lg">{{ number_format($invoice->total_amount, 2) }} ريال</span></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <!-- Transactions -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 flex justify-between items-center">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-exchange-alt"></i>
                    المعاملات المالية
                </h5>
                @if($remainingAmount > 0)
                <button onclick="showAddTransactionModal()" class="px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all text-sm">
                    <i class="fas fa-plus"></i>
                    إضافة معاملة
                </button>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px]">
                    <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr class="text-right">
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">طريقة الدفع</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">التاريخ</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المرجع</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoice->transactions as $transaction)
                        <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                            <td class="px-4 py-3 text-secondary-600">{{ $transaction->id }}</td>
                            <td class="px-4 py-3 font-semibold text-secondary-800">{{ number_format($transaction->amount, 2) }} ريال</span></td>
                            <td class="px-4 py-3">{{ $transaction->paymentMethod->name ?? '—' }}</span></td>
                            <td class="px-4 py-3 text-secondary-500 text-sm">{{ $transaction->transaction_date->format('Y-m-d H:i') }}</span></td>
                            <td class="px-4 py-3 text-secondary-500">{{ $transaction->reference ?? '—' }}</span></td>
                            <td class="px-4 py-3">
                                @php
                                    $transStatusColors = [
                                        'ناجحة' => 'bg-emerald-100 text-emerald-700',
                                        'فشلت' => 'bg-rose-100 text-rose-700',
                                        'قيد_الانتظار' => 'bg-amber-100 text-amber-700',
                                    ];
                                @endphp
                                <span class="inline-flex px-2 py-1 rounded-full text-xs {{ $transStatusColors[$transaction->status] ?? 'bg-secondary-100' }}">
                                    {{ $transaction->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-secondary-500">
                                <i class="fas fa-exchange-alt fa-3x opacity-30 mb-3 block"></i>
                                لا توجد معاملات
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="flex flex-wrap gap-3">
            @if($invoice->invoice_status != 'مدفوعة')
                <button onclick="markAsPaid({{ $invoice->id }})" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    تحديد كمدفوعة
                </button>
            @endif
            @if($invoice->invoice_status == 'بانتظار')
                <button onclick="sendInvoice({{ $invoice->id }})" class="px-5 py-2.5 bg-sky-500 hover:bg-sky-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i>
                    إرسال للعميل
                </button>
            @endif
            <a href="{{ route('admin.invoices.download', $invoice->id) }}" class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2" target="_blank">
                <i class="fas fa-download"></i>
                تحميل PDF
            </a>
        </div>
    </div>
</div>

<!-- Add Transaction Modal -->
<div id="transactionModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-lg mx-4">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">إضافة معاملة مالية جديدة</h5>
            <button onclick="closeTransactionModal()" class="text-secondary-400 hover:text-secondary-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('admin.invoices.add-transaction', $invoice->id) }}" method="POST" class="p-5">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">المبلغ <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" step="0.01" name="amount" class="w-full px-4 py-2 border border-secondary-300 rounded-xl" max="{{ $remainingAmount }}" required>
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">ريال</span>
                    </div>
                    <p class="text-xs text-secondary-400 mt-1">الحد الأقصى: {{ number_format($remainingAmount, 2) }} ريال</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">طريقة الدفع <span class="text-red-500">*</span></label>
                    <select name="payment_method_id" class="w-full px-4 py-2 border border-secondary-300 rounded-xl" required>
                        <option value="">اختر طريقة الدفع</option>
                        @foreach($paymentMethods as $method)
                            <option value="{{ $method->id }}">{{ $method->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ المعاملة <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="transaction_date" class="w-full px-4 py-2 border border-secondary-300 rounded-xl" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">المرجع</label>
                    <input type="text" name="reference" class="w-full px-4 py-2 border border-secondary-300 rounded-xl" placeholder="رقم الإيصال / رقم الحوالة">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">الحالة <span class="text-red-500">*</span></label>
                    <select name="status" class="w-full px-4 py-2 border border-secondary-300 rounded-xl" required>
                        <option value="ناجحة">ناجحة</option>
                        <option value="قيد_الانتظار">قيد الانتظار</option>
                        <option value="فشلت">فشلت</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-secondary-200">
                <button type="button" onclick="closeTransactionModal()" class="px-4 py-2 bg-secondary-200 rounded-lg">إلغاء</button>
                <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-lg">إضافة</button>
            </div>
        </form>
    </div>
</div>

<!-- Hidden Forms -->
<form id="send-invoice-form" method="POST" class="hidden">
    @csrf
</form>
<form id="mark-paid-form" method="POST" class="hidden">
    @csrf
</form>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Payment Chart
var ctx = document.getElementById('paymentChart').getContext('2d');
var paymentChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['مدفوع', 'متبقي'],
        datasets: [{
            data: [{{ $paidAmount }}, {{ $remainingAmount }}],
            backgroundColor: ['#10b981', '#ef4444'],
            borderWidth: 0,
            hoverOffset: 10
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: { family: 'Tajawal' }
                }
            }
        },
        cutout: '60%'
    }
});

function sendInvoice(invoiceId) {
    confirmDialog('تأكيد الإرسال', 'هل أنت متأكد من إرسال هذه الفاتورة للعميل؟').then((result) => {
        if (result.isConfirmed) {
            $('#send-invoice-form').attr('action', '{{ url("admin/invoices") }}/' + invoiceId + '/send');
            $('#send-invoice-form').submit();
        }
    });
}

function markAsPaid(invoiceId) {
    confirmDialog('تأكيد الدفع', 'هل أنت متأكد من تحديد هذه الفاتورة كمدفوعة؟').then((result) => {
        if (result.isConfirmed) {
            $('#mark-paid-form').attr('action', '{{ url("admin/invoices") }}/' + invoiceId + '/mark-paid');
            $('#mark-paid-form').submit();
        }
    });
}

function showAddTransactionModal() {
    $('#transactionModal').removeClass('hidden');
}

function closeTransactionModal() {
    $('#transactionModal').addClass('hidden');
}

$('#transactionModal').on('click', function(e) {
    if (e.target === this) closeTransactionModal();
});
</script>
@endsection