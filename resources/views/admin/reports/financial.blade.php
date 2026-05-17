@extends('admin.layouts.master')

@section('title', 'التقرير المالي')
@section('page-title', 'التقرير المالي')

@section('content')
<!-- Filter Card -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 mb-6 overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-rose-500 to-rose-600">
        <h5 class="font-bold text-white flex items-center gap-2">
            <i class="fas fa-filter"></i> فلترة التقرير المالي
        </h5>
    </div>
    <div class="p-4">
        <form method="GET" action="{{ route('admin.reports.financial') }}">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">من تاريخ</label>
                    <input type="date" name="date_from" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500" value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}">
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">إلى تاريخ</label>
                    <input type="date" name="date_to" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500" value="{{ request('date_to', now()->format('Y-m-d')) }}">
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">السنة</label>
                    <select name="year" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500">
                        @for($y = date('Y') - 5; $y <= date('Y') + 1; $y++)
                            <option value="{{ $y }}" {{ ($year ?? date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap gap-3 mt-4">
                <button type="submit" class="px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center gap-2">
                    <i class="fas fa-search"></i> عرض التقرير
                </button>
                <a href="{{ route('admin.reports.financial', array_merge(request()->all(), ['export' => 'excel'])) }}" class="px-5 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg transition-all flex items-center gap-2">
                    <i class="fas fa-file-excel"></i> تصدير Excel
                </a>
                <a href="{{ route('admin.reports.financial', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="px-5 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg transition-all flex items-center gap-2">
                    <i class="fas fa-file-pdf"></i> تصدير PDF
                </a>
            </div>
        </form>
    </div>
</div>

@if(request()->has('date_from') && request()->has('date_to'))
<!-- Financial Summary -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/70 text-sm">إجمالي الفواتير</p>
                <p class="text-2xl font-bold">{{ $stats['total_invoices'] }}</p>
            </div>
            <i class="fas fa-file-invoice text-3xl text-white/30"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/70 text-sm">فواتير مدفوعة</p>
                <p class="text-2xl font-bold">{{ $stats['paid_invoices'] }}</p>
            </div>
            <i class="fas fa-check-circle text-3xl text-white/30"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/70 text-sm">فواتير معلقة</p>
                <p class="text-2xl font-bold">{{ $stats['pending_invoices'] }}</p>
            </div>
            <i class="fas fa-clock text-3xl text-white/30"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/70 text-sm">نسبة التحصيل</p>
                <p class="text-2xl font-bold">
                    @if($stats['total_invoice_amount'] > 0)
                        {{ round(($stats['paid_amount'] / $stats['total_invoice_amount']) * 100, 2) }}%
                    @else
                        0%
                    @endif
                </p>
            </div>
            <i class="fas fa-chart-line text-3xl text-white/30"></i>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl p-4 text-white">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-money-bill text-xl"></i>
            </div>
            <div>
                <p class="text-white/70 text-sm">إجمالي المبالغ</p>
                <p class="text-xl font-bold">{{ number_format($stats['total_invoice_amount'], 2) }} ريال</p>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-4 text-white">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-hand-holding-usd text-xl"></i>
            </div>
            <div>
                <p class="text-white/70 text-sm">المبالغ المدفوعة</p>
                <p class="text-xl font-bold">{{ number_format($stats['paid_amount'], 2) }} ريال</p>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-br from-rose-500 to-rose-600 rounded-2xl p-4 text-white">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-xl"></i>
            </div>
            <div>
                <p class="text-white/70 text-sm">المبالغ المتبقية</p>
                <p class="text-xl font-bold">{{ number_format($stats['pending_amount'], 2) }} ريال</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg p-4">
        <h5 class="font-bold text-secondary-800 dark:text-white mb-4">توزيع المعاملات حسب طريقة الدفع</h5>
        <canvas id="paymentMethodChart" height="300"></canvas>
    </div>
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg p-4">
        <h5 class="font-bold text-secondary-800 dark:text-white mb-4">الإيرادات الشهرية لسنة {{ $year }}</h5>
        <canvas id="monthlyChart" height="300"></canvas>
    </div>
</div>

<!-- Monthly Details Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden mb-6">
    <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
        <h5 class="font-bold text-white">تفاصيل الإيرادات الشهرية</h5>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الشهر</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">عدد الفواتير</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">إجمالي المبالغ</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبالغ المدفوعة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبالغ المتبقية</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">نسبة التحصيل</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $months = [1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل', 5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس', 9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'];
                @endphp
                @foreach($monthlyStats as $stat)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                    <td class="px-4 py-3 font-semibold text-secondary-800">{{ $months[$stat->month] }}</td>
                    <td class="px-4 py-3 text-secondary-600">{{ $stat->count }}</td>
                    <td class="px-4 py-3 text-secondary-800">{{ number_format($stat->total, 2) }} ريال</span></td>
                    <td class="px-4 py-3 text-emerald-600">{{ number_format($stat->paid, 2) }} ريال</span></td>
                    <td class="px-4 py-3 text-rose-600">{{ number_format($stat->total - $stat->paid, 2) }} ريال</span></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="flex-1 h-1.5 bg-secondary-200 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $stat->total > 0 ? round(($stat->paid / $stat->total) * 100, 2) : 0 }}%"></div>
                            </div>
                            <span class="text-xs text-secondary-500">{{ $stat->total > 0 ? round(($stat->paid / $stat->total) * 100, 2) : 0 }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-secondary-100 dark:bg-secondary-700">
                <tr class="font-bold">
                    <td class="px-4 py-3 text-secondary-800">الإجمالي</td>
                    <td class="px-4 py-3 text-secondary-800">{{ $monthlyStats->sum('count') }}</td>
                    <td class="px-4 py-3 text-secondary-800">{{ number_format($monthlyStats->sum('total'), 2) }} ريال</td>
                    <td class="px-4 py-3 text-emerald-700">{{ number_format($monthlyStats->sum('paid'), 2) }} ريال</td>
                    <td class="px-4 py-3 text-rose-700">{{ number_format($monthlyStats->sum('total') - $monthlyStats->sum('paid'), 2) }} ريال</td>
                    <td class="px-4 py-3 text-secondary-800">{{ $monthlyStats->sum('total') > 0 ? round(($monthlyStats->sum('paid') / $monthlyStats->sum('total')) * 100, 2) : 0 }}%</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Transactions Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-info-500 to-info-600">
        <h5 class="font-bold text-white">المعاملات المالية</h5>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الفاتورة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">طريقة الدفع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">التاريخ</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المرجع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stats['transactions'] ?? [] as $transaction)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                    <td class="px-4 py-3 text-secondary-600">{{ $transaction->id }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.invoices.show', $transaction->invoice_id) }}" class="text-primary-600">#{{ $transaction->invoice_id }}</a>
                    </td>
                    <td class="px-4 py-3 text-secondary-800 font-semibold">{{ number_format($transaction->amount, 2) }} ريال</span></td>
                    <td class="px-4 py-3 text-secondary-600">{{ $transaction->paymentMethod->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-secondary-500">{{ $transaction->transaction_date->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3 text-secondary-500">{{ $transaction->reference ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-1 rounded-full text-xs {{ $transaction->status == 'ناجحة' ? 'bg-emerald-100 text-emerald-700' : ($transaction->status == 'فشلت' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                            {{ $transaction->status }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Payment Method Chart
    var paymentCtx = document.getElementById('paymentMethodChart').getContext('2d');
    new Chart(paymentCtx, {
        type: 'pie',
        data: {
            labels: [@foreach($stats['by_payment_method'] as $method) '{{ $method["method"] }}', @endforeach],
            datasets: [{
                data: [@foreach($stats['by_payment_method'] as $method) {{ $method['total'] }}, @endforeach],
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6']
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: function(context) { return context.label + ': ' + context.raw.toFixed(2) + ' ريال'; } } } } }
    });
    
    // Monthly Chart
    var monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: [@foreach($monthlyStats as $stat) '{{ $months[$stat->month] }}', @endforeach],
            datasets: [
                { label: 'إجمالي الفواتير', data: [@foreach($monthlyStats as $stat) {{ $stat->total }}, @endforeach], backgroundColor: 'rgba(14, 165, 233, 0.6)', borderColor: '#0ea5e9', borderWidth: 1 },
                { label: 'المدفوع', data: [@foreach($monthlyStats as $stat) {{ $stat->paid }}, @endforeach], backgroundColor: 'rgba(16, 185, 129, 0.6)', borderColor: '#10b981', borderWidth: 1 }
            ]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true, title: { display: true, text: 'المبلغ (ريال)' } } } }
    });
});
</script>
@endpush
@endif
@endsection