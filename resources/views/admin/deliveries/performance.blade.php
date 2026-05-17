@extends('admin.layouts.master')

@section('title', 'تقرير أداء التوصيل')
@section('page-title', 'تقرير أداء مندوبي التوصيل')

@section('content')
<!-- Filter Card -->
<div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden mb-6">
    <div class="p-4 border-b border-secondary-200 dark:border-secondary-700">
        <h3 class="font-bold text-secondary-800 dark:text-white">فلترة التقرير</h3>
    </div>
    <div class="p-4">
        <form method="GET" action="{{ route('admin.deliveries.performance') }}">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">من تاريخ <span class="text-red-500">*</span></label>
                    <input type="date" name="date_from" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white" value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}" required>
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">إلى تاريخ <span class="text-red-500">*</span></label>
                    <input type="date" name="date_to" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white" value="{{ request('date_to', now()->format('Y-m-d')) }}" required>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-chart-line"></i>
                        عرض التقرير
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(request()->has('date_from') && request()->has('date_to'))
<!-- Report Content -->
<div class="space-y-6">
    <!-- Summary Card -->
    <div class="bg-gradient-to-r from-info-500 to-info-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h5 class="font-bold text-xl">ملخص أداء المندوبين</h5>
                <p class="text-white/80 text-sm mt-1">للفترة من {{ request('date_from') }} إلى {{ request('date_to') }}</p>
            </div>
            <div class="flex gap-3">
                <div class="bg-white/20 rounded-lg px-4 py-2 text-center">
                    <p class="text-2xl font-bold">{{ $report->count() }}</p>
                    <p class="text-xs text-white/80">عدد المندوبين</p>
                </div>
                <div class="bg-white/20 rounded-lg px-4 py-2 text-center">
                    <p class="text-2xl font-bold">{{ $report->sum('total_deliveries') }}</p>
                    <p class="text-xs text-white/80">إجمالي التوصيلات</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Table -->
    <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                    <tr class="text-right">
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">اسم المندوب</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">رقم الهاتف</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">عدد التوصيلات</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">متوسط وقت التوصيل</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                    </table>
                </thead>
                <tbody>
                    @forelse($report as $index => $man)
                    <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                        <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-primary-100 dark:bg-primary-900/30 rounded-full flex items-center justify-center text-primary-600 font-bold">
                                    {{ substr($man['name'], 0, 1) }}
                                </div>
                                <span class="font-semibold text-secondary-800 dark:text-white">{{ $man['name'] }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-secondary-500 hidden md:table-cell">{{ $man['phone'] }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-1 bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 rounded-full text-sm font-semibold">{{ $man['total_deliveries'] }}</span>
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell">
                            @if($man['avg_time'] > 0)
                                @php
                                    $hours = floor($man['avg_time'] / 60);
                                    $minutes = $man['avg_time'] % 60;
                                @endphp
                                <span class="text-secondary-600 dark:text-secondary-400">
                                    {{ $hours > 0 ? $hours . ' ساعة ' : '' }}{{ $minutes }} دقيقة
                                </span>
                            @else
                                <span class="text-secondary-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.users.show', $man['id'] ?? 0) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white flex items-center justify-center transition-all" title="عرض المندوب">
                                <i class="fas fa-user text-sm"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-secondary-500">
                            <i class="fas fa-chart-line fa-3x opacity-30 mb-3 block"></i>
                            لا توجد بيانات للفترة المحددة
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Deliveries Chart -->
        <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white">توزيع التوصيلات حسب المندوبين</h5>
            </div>
            <div class="p-4">
                <canvas id="deliveriesChart" height="300"></canvas>
            </div>
        </div>
        
        <!-- Average Time Chart -->
        <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
                <h5 class="font-bold text-white">متوسط أوقات التوصيل</h5>
            </div>
            <div class="p-4">
                <canvas id="timeChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    @if(request()->has('date_from') && request()->has('date_to') && $report->count() > 0)
    // Deliveries Chart
    var deliveriesCtx = document.getElementById('deliveriesChart').getContext('2d');
    var deliveriesChart = new Chart(deliveriesCtx, {
        type: 'bar',
        data: {
            labels: [
                @foreach($report as $man)
                    '{{ $man['name'] }}',
                @endforeach
            ],
            datasets: [{
                label: 'عدد التوصيلات',
                data: [
                    @foreach($report as $man)
                        {{ $man['total_deliveries'] }},
                    @endforeach
                ],
                backgroundColor: 'rgba(16, 185, 129, 0.6)',
                borderColor: '#10b981',
                borderWidth: 1,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: { family: 'Tajawal' }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    stepSize: 1,
                    ticks: { font: { family: 'Tajawal' } },
                    grid: { color: '#e2e8f0' }
                },
                x: {
                    ticks: { font: { family: 'Tajawal' } },
                    grid: { display: false }
                }
            }
        }
    });
    
    // Average Time Chart
    var timeCtx = document.getElementById('timeChart').getContext('2d');
    var timeChart = new Chart(timeCtx, {
        type: 'line',
        data: {
            labels: [
                @foreach($report as $man)
                    '{{ $man['name'] }}',
                @endforeach
            ],
            datasets: [{
                label: 'متوسط الوقت (دقائق)',
                data: [
                    @foreach($report as $man)
                        {{ $man['avg_time'] }},
                    @endforeach
                ],
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                borderColor: '#f59e0b',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#f59e0b',
                pointBorderColor: '#fff',
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: { family: 'Tajawal' }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { font: { family: 'Tajawal' } },
                    grid: { color: '#e2e8f0' }
                },
                x: {
                    ticks: { font: { family: 'Tajawal' } },
                    grid: { display: false }
                }
            }
        }
    });
    @endif
});
</script>
@endpush