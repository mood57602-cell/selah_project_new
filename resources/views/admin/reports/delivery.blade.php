@extends('admin.layouts.master')

@section('title', 'تقرير التوصيل')
@section('page-title', 'تقرير أداء التوصيل')

@section('content')
<!-- Filter Card -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 mb-6 overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-teal-500 to-teal-600">
        <h5 class="font-bold text-white flex items-center gap-2">
            <i class="fas fa-filter"></i> فلترة التقرير
        </h5>
    </div>
    <div class="p-4">
        <form method="GET" action="{{ route('admin.reports.delivery') }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">من تاريخ</label>
                    <input type="date" name="date_from" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500" value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}" required>
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">إلى تاريخ</label>
                    <input type="date" name="date_to" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500" value="{{ request('date_to', now()->format('Y-m-d')) }}" required>
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">حالة التوصيل</label>
                    <select name="status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500">
                        <option value="">الكل</option>
                        <option value="بانتظار" {{ request('status') == 'بانتظار' ? 'selected' : '' }}>بانتظار</option>
                        <option value="تم_الاستلام" {{ request('status') == 'تم_الاستلام' ? 'selected' : '' }}>تم الاستلام</option>
                        <option value="في_الطريق" {{ request('status') == 'في_الطريق' ? 'selected' : '' }}>في الطريق</option>
                        <option value="تم_التسليم" {{ request('status') == 'تم_التسليم' ? 'selected' : '' }}>تم التسليم</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">مندوب التوصيل</label>
                    <select name="delivery_man_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500">
                        <option value="">الكل</option>
                        @foreach($deliveryMen as $man)
                            <option value="{{ $man->id }}" {{ request('delivery_man_id') == $man->id ? 'selected' : '' }}>
                                {{ $man->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap gap-3 mt-4">
                <button type="submit" class="px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center gap-2">
                    <i class="fas fa-search"></i> عرض التقرير
                </button>
                <a href="{{ route('admin.reports.delivery', array_merge(request()->all(), ['export' => 'excel'])) }}" class="px-5 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg transition-all flex items-center gap-2">
                    <i class="fas fa-file-excel"></i> تصدير Excel
                </a>
                <a href="{{ route('admin.reports.delivery', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="px-5 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg transition-all flex items-center gap-2">
                    <i class="fas fa-file-pdf"></i> تصدير PDF
                </a>
            </div>
        </form>
    </div>
</div>

@if(request()->has('date_from') && request()->has('date_to'))
<!-- Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/70 text-sm">إجمالي التوصيلات</p>
                <p class="text-2xl font-bold">{{ $stats['total'] }}</p>
            </div>
            <i class="fas fa-truck text-3xl text-white/30"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/70 text-sm">بانتظار</p>
                <p class="text-2xl font-bold">{{ $stats['pending'] }}</p>
            </div>
            <i class="fas fa-clock text-3xl text-white/30"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-sky-500 to-sky-600 rounded-2xl p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/70 text-sm">في الطريق</p>
                <p class="text-2xl font-bold">{{ $stats['on_way'] }}</p>
            </div>
            <i class="fas fa-road text-3xl text-white/30"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/70 text-sm">تم التسليم</p>
                <p class="text-2xl font-bold">{{ $stats['delivered'] }}</p>
            </div>
            <i class="fas fa-check-circle text-3xl text-white/30"></i>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-gradient-to-br from-info-500 to-info-600 rounded-2xl p-4 text-white">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-hourglass-half text-xl"></i>
            </div>
            <div>
                <p class="text-white/70 text-sm">متوسط وقت التوصيل</p>
                <p class="text-2xl font-bold">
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
        </div>
    </div>
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-4 text-white">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-line text-xl"></i>
            </div>
            <div>
                <p class="text-white/70 text-sm">نسبة الإنجاز</p>
                <p class="text-2xl font-bold">
                    @if($stats['total'] > 0)
                        {{ round(($stats['delivered'] / $stats['total']) * 100, 2) }}%
                    @else
                        0%
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg p-4">
        <h5 class="font-bold text-secondary-800 dark:text-white mb-4">توزيع التوصيلات حسب الحالة</h5>
        <canvas id="statusChart" height="300"></canvas>
    </div>
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg p-4">
        <h5 class="font-bold text-secondary-800 dark:text-white mb-4">أداء مندوبي التوصيل</h5>
        <canvas id="performanceChart" height="300"></canvas>
    </div>
</div>

<!-- Performance Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden mb-6">
    <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
        <h5 class="font-bold text-white">تفاصيل أداء مندوبي التوصيل</h5>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">اسم المندوب</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الهاتف</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">عدد التوصيلات</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">تم التسليم</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">نسبة الإنجاز</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">متوسط الوقت</th>
                </tr>
            </thead>
            <tbody>
                @foreach($performanceByMan as $index => $man)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                    <td class="px-4 py-3 text-secondary-600">{{ $index + 1 }}</td>
                    <td class="px-4 py-3 font-semibold text-secondary-800 dark:text-white">{{ $man['name'] }}</td>
                    <td class="px-4 py-3 text-secondary-500">{{ $man['phone'] ?? '—' }}</td>
                    <td class="px-4 py-3 text-secondary-600">{{ $man['total'] }}</td>
                    <td class="px-4 py-3 text-emerald-600 font-semibold">{{ $man['delivered'] ?? 0 }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="flex-1 h-1.5 bg-secondary-200 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $man['total'] > 0 ? round(($man['delivered'] / $man['total']) * 100, 2) : 0 }}%"></div>
                            </div>
                            <span class="text-xs text-secondary-500">{{ $man['total'] > 0 ? round(($man['delivered'] / $man['total']) * 100, 2) : 0 }}%</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-secondary-600">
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
    </div>
</div>

<!-- Deliveries Details Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-info-500 to-info-600">
        <h5 class="font-bold text-white">تفاصيل التوصيلات</h5>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الطلب</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">مندوب التوصيل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">العميل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">العنوان</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">تاريخ الاستلام</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">تاريخ التسليم</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الوقت المستغرق</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deliveries as $delivery)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                    <td class="px-4 py-3 text-secondary-600">#{{ $delivery->id }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.orders.show', $delivery->order_id) }}" class="text-primary-600 font-semibold">#{{ $delivery->order_id }}</a>
                    </td>
                    <td class="px-4 py-3">
                        @if($delivery->deliveryMan)
                            <a href="{{ route('admin.users.show', $delivery->deliveryMan->id) }}" class="text-secondary-800 hover:text-primary-600">{{ $delivery->deliveryMan->full_name }}</a>
                        @else
                            <span class="text-secondary-400">غير معين</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-secondary-600">{{ $delivery->order->grocery->owner->full_name ?? '—' }}</td>
                    <td class="px-4 py-3 text-secondary-500 text-sm max-w-[200px] truncate">{{ $delivery->order->delivery_address ?? '—' }}</table>
                    <td class="px-4 py-3">
                        @php
                            $deliveryColors = [
                                'بانتظار' => 'bg-amber-100 text-amber-700',
                                'تم_الاستلام' => 'bg-sky-100 text-sky-700',
                                'في_الطريق' => 'bg-blue-100 text-blue-700',
                                'تم_التسليم' => 'bg-emerald-100 text-emerald-700'
                            ];
                        @endphp
                        <span class="inline-flex px-2 py-1 rounded-full text-xs {{ $deliveryColors[$delivery->status] ?? 'bg-secondary-100' }}">
                            {{ $delivery->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-secondary-500">{{ $delivery->picked_up_at ? $delivery->picked_up_at->format('Y-m-d H:i') : '—' }}</td>
                    <td class="px-4 py-3 text-secondary-500">{{ $delivery->delivered_at ? $delivery->delivered_at->format('Y-m-d H:i') : '—' }}</td>
                    <td class="px-4 py-3 text-secondary-600">
                        @if($delivery->picked_up_at && $delivery->delivered_at)
                            @php
                                $minutes = $delivery->picked_up_at->diffInMinutes($delivery->delivered_at);
                                $hours = floor($minutes / 60);
                                $mins = $minutes % 60;
                            @endphp
                            {{ $hours > 0 ? $hours . ' ساعة ' : '' }}{{ $mins }} دقيقة
                        @else
                            —
                        @endif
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
    // Status Chart
    var statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: ['بانتظار', 'تم الاستلام', 'في الطريق', 'تم التسليم'],
            datasets: [{
                data: [{{ $stats['pending'] }}, {{ $stats['picked_up'] ?? 0 }}, {{ $stats['on_way'] }}, {{ $stats['delivered'] }}],
                backgroundColor: ['#f59e0b', '#0ea5e9', '#3b82f6', '#10b981']
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
    
    // Performance Chart
    var performanceCtx = document.getElementById('performanceChart').getContext('2d');
    new Chart(performanceCtx, {
        type: 'bar',
        data: {
            labels: [@foreach($performanceByMan as $man) '{{ Str::limit($man['name'], 10) }}', @endforeach],
            datasets: [
                {
                    label: 'عدد التوصيلات',
                    data: [@foreach($performanceByMan as $man) {{ $man['total'] }}, @endforeach],
                    backgroundColor: 'rgba(59, 130, 246, 0.6)',
                    borderColor: '#3b82f6',
                    borderWidth: 1,
                    yAxisID: 'y'
                },
                {
                    label: 'متوسط الوقت (دقائق)',
                    data: [@foreach($performanceByMan as $man) {{ $man['avg_time'] }}, @endforeach],
                    backgroundColor: 'rgba(16, 185, 129, 0.6)',
                    borderColor: '#10b981',
                    borderWidth: 1,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, position: 'left', title: { display: true, text: 'عدد التوصيلات' } },
                y1: { beginAtZero: true, position: 'right', title: { display: true, text: 'الوقت (دقائق)' }, grid: { drawOnChartArea: false } }
            }
        }
    });
});
</script>
@endpush
@endif
@endsection