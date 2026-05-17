@extends('admin.layouts.master')

@section('title', 'إحصائيات الفواتير')
@section('page-title', 'إحصائيات الفواتير')

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.invoices.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للفواتير
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Filter Card -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-filter"></i>
                فلترة الإحصائيات
            </h5>
            <p class="text-white/80 text-sm mt-1">اختر السنة لعرض الإحصائيات الشهرية</p>
        </div>
        <div class="p-5">
            <form method="GET" action="{{ route('admin.invoices.statistics') }}" class="flex flex-col sm:flex-row gap-4 items-end">
                <div class="w-full sm:w-64">
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">السنة</label>
                    <select name="year" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500">
                        @for($y = date('Y') - 5; $y <= date('Y') + 1; $y++)
                            <option value="{{ $y }}" {{ ($year ?? date('Y')) == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div>
                    <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-chart-bar"></i>
                        عرض الإحصائيات
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-500 to-indigo-700">
            <div class="relative p-4">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-white/70 text-xs">إجمالي الفواتير</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($statusStats->sum('count')) }}</p>
                    </div>
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-file-invoice text-white text-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
            <div class="relative p-4">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-white/70 text-xs">مدفوعة</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($statusStats->where('invoice_status', 'مدفوعة')->first()->count ?? 0) }}</p>
                    </div>
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-white text-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
            <div class="relative p-4">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-white/70 text-xs">بانتظار</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($statusStats->where('invoice_status', 'بانتظار')->first()->count ?? 0) }}</p>
                    </div>
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clock text-white text-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-sky-500 to-sky-700">
            <div class="relative p-4">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-white/70 text-xs">مرسلة</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($statusStats->where('invoice_status', 'مرسلة')->first()->count ?? 0) }}</p>
                    </div>
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-paper-plane text-white text-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Status Distribution Chart -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-pie"></i>
                    توزيع الفواتير حسب الحالة
                </h5>
            </div>
            <div class="p-5">
                <canvas id="statusChart" height="300"></canvas>
            </div>
        </div>

        <!-- Monthly Revenue Chart -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-line"></i>
                    الإيرادات الشهرية لسنة {{ $year }}
                </h5>
            </div>
            <div class="p-5">
                <canvas id="monthlyChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Monthly Details Table -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-table"></i>
                تفاصيل الإحصائيات الشهرية
            </h5>
            <p class="text-white/80 text-sm mt-1">تفصيل الفواتير والإيرادات لكل شهر من سنة {{ $year }}</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px]">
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
                        $totalCount = 0;
                        $totalAmount = 0;
                        $totalPaid = 0;
                    @endphp
                    @foreach($monthlyStats as $stat)
                        @php
                            $totalCount += $stat->count;
                            $totalAmount += $stat->total;
                            $totalPaid += $stat->paid;
                            $remaining = $stat->total - $stat->paid;
                            $percentage = $stat->total > 0 ? round(($stat->paid / $stat->total) * 100, 2) : 0;
                        @endphp
                        <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                            <td class="px-4 py-3 font-semibold text-secondary-800">{{ $months[$stat->month] }}</td>
                            <td class="px-4 py-3 text-secondary-600">{{ number_format($stat->count) }}</td>
                            <td class="px-4 py-3 text-secondary-800">{{ number_format($stat->total, 2) }} ريال</span></td>
                            <td class="px-4 py-3 text-emerald-600">{{ number_format($stat->paid, 2) }} ريال</span></td>
                            <td class="px-4 py-3 text-rose-600">{{ number_format($remaining, 2) }} ريال</span></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-1.5 bg-secondary-200 rounded-full overflow-hidden">
                                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="text-xs text-secondary-500">{{ $percentage }}%</span>
                                </div>
                            </span>
                        </span>
                    @endforeach
                </tbody>
                <tfoot class="bg-secondary-100 dark:bg-secondary-700">
                    <tr class="font-bold">
                        <td class="px-4 py-3 text-secondary-800">الإجمالي</td>
                        <td class="px-4 py-3 text-secondary-800">{{ number_format($totalCount) }}</td>
                        <td class="px-4 py-3 text-secondary-800">{{ number_format($totalAmount, 2) }} ريال</td>
                        <td class="px-4 py-3 text-emerald-700">{{ number_format($totalPaid, 2) }} ريال</td>
                        <td class="px-4 py-3 text-rose-700">{{ number_format($totalAmount - $totalPaid, 2) }} ريال</td>
                        <td class="px-4 py-3 text-secondary-800">{{ $totalAmount > 0 ? round(($totalPaid / $totalAmount) * 100, 2) : 0 }}%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Status Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @foreach($statusStats as $stat)
            @php
                $bgColor = $stat->invoice_status == 'مدفوعة' ? 'from-emerald-500 to-emerald-600' : ($stat->invoice_status == 'مرسلة' ? 'from-sky-500 to-sky-600' : 'from-amber-500 to-amber-600');
                $icon = $stat->invoice_status == 'مدفوعة' ? 'fa-check-circle' : ($stat->invoice_status == 'مرسلة' ? 'fa-paper-plane' : 'fa-clock');
            @endphp
            <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br {{ $bgColor }}">
                <div class="relative p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-white/70 text-sm">الفواتير {{ $stat->invoice_status }}</p>
                            <p class="text-2xl font-bold text-white">{{ number_format($stat->count) }}</p>
                            <p class="text-xs text-white/50 mt-1">{{ number_format($stat->total, 2) }} ريال</p>
                        </div>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas {{ $icon }} text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="w-full h-1 bg-white/20 rounded-full overflow-hidden">
                            <div class="h-full bg-white rounded-full" style="width: {{ $statusStats->sum('count') > 0 ? ($stat->count / $statusStats->sum('count') * 100) : 0 }}%"></div>
                        </div>
                        <span class="text-white/60 text-xs mt-1 inline-block">{{ number_format($statusStats->sum('count') > 0 ? ($stat->count / $statusStats->sum('count') * 100) : 0, 1) }}% من الإجمالي</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Status Distribution Chart (Pie)
    var statusCtx = document.getElementById('statusChart').getContext('2d');
    var statusChart = new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: ['بانتظار', 'مرسلة', 'مدفوعة'],
            datasets: [{
                data: [
                    {{ $statusStats->where('invoice_status', 'بانتظار')->first()->count ?? 0 }},
                    {{ $statusStats->where('invoice_status', 'مرسلة')->first()->count ?? 0 }},
                    {{ $statusStats->where('invoice_status', 'مدفوعة')->first()->count ?? 0 }}
                ],
                backgroundColor: ['#f59e0b', '#0ea5e9', '#10b981'],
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
                        font: { family: 'Tajawal', size: 12 },
                        usePointStyle: true,
                        boxWidth: 10
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.raw || 0;
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                            return `${label}: ${value} فاتورة (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    // Monthly Chart (Bar)
    var monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    var monthlyChart = new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: [
                @foreach($monthlyStats as $stat)
                    @php $months = [1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل', 5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس', 9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر']; @endphp
                    '{{ $months[$stat->month] }}',
                @endforeach
            ],
            datasets: [
                {
                    label: 'إجمالي الفواتير',
                    data: [@foreach($monthlyStats as $stat) {{ $stat->total }}, @endforeach],
                    backgroundColor: 'rgba(14, 165, 233, 0.7)',
                    borderColor: '#0ea5e9',
                    borderWidth: 1,
                    borderRadius: 8,
                    barPercentage: 0.65,
                    categoryPercentage: 0.8
                },
                {
                    label: 'المدفوع',
                    data: [@foreach($monthlyStats as $stat) {{ $stat->paid }}, @endforeach],
                    backgroundColor: 'rgba(16, 185, 129, 0.7)',
                    borderColor: '#10b981',
                    borderWidth: 1,
                    borderRadius: 8,
                    barPercentage: 0.65,
                    categoryPercentage: 0.8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: { family: 'Tajawal', size: 12 },
                        usePointStyle: true,
                        boxWidth: 10
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.dataset.label || '';
                            var value = context.raw || 0;
                            return `${label}: ${value.toLocaleString('ar-YE')} ريال`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'المبلغ (ريال)',
                        font: { family: 'Tajawal', size: 12 }
                    },
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString('ar-YE');
                        },
                        font: { family: 'Tajawal', size: 11 }
                    },
                    grid: { color: '#e2e8f0' }
                },
                x: {
                    title: {
                        display: true,
                        text: 'الشهر',
                        font: { family: 'Tajawal', size: 12 }
                    },
                    ticks: { font: { family: 'Tajawal', size: 11 } },
                    grid: { display: false }
                }
            }
        }
    });
});
</script>
@endpush
@endsection