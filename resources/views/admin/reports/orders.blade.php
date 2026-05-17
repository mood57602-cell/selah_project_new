@extends('admin.layouts.master')

@section('title', 'تقرير الطلبات')
@section('page-title', 'تقرير الطلبات')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">فلترة التقرير</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.reports.orders') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>من تاريخ</label>
                                <input type="date" name="date_from" class="form-control" value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>إلى تاريخ</label>
                                <input type="date" name="date_to" class="form-control" value="{{ request('date_to', now()->format('Y-m-d')) }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>حالة الطلب</label>
                                <select name="status" class="form-control">
                                    <option value="">الكل</option>
                                    <option value="قيد_الانتظار" {{ request('status') == 'قيد_الانتظار' ? 'selected' : '' }}>قيد الانتظار</option>
                                    <option value="قيد_المعالجة" {{ request('status') == 'قيد_المعالجة' ? 'selected' : '' }}>قيد المعالجة</option>
                                    <option value="مكتمل" {{ request('status') == 'مكتمل' ? 'selected' : '' }}>مكتمل</option>
                                    <option value="ملغي" {{ request('status') == 'ملغي' ? 'selected' : '' }}>ملغي</option>
                                    <option value="مرفوض" {{ request('status') == 'مرفوض' ? 'selected' : '' }}>مرفوض</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>طريقة الدفع</label>
                                <select name="payment_method_id" class="form-control">
                                    <option value="">الكل</option>
                                    @foreach($paymentMethods as $method)
                                        <option value="{{ $method->id }}" {{ request('payment_method_id') == $method->id ? 'selected' : '' }}>
                                            {{ $method->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> عرض التقرير
                            </button>
                            <a href="{{ route('admin.reports.orders', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success">
                                <i class="fas fa-file-excel"></i> تصدير Excel
                            </a>
                            <a href="{{ route('admin.reports.orders', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> تصدير PDF
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if(request()->has('date_from') || request()->has('date_to'))
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">إحصائيات سريعة</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-info"><i class="fas fa-shopping-cart"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">إجمالي الطلبات</span>
                                <span class="info-box-number">{{ $stats['total'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">مكتمل</span>
                                <span class="info-box-number">{{ $stats['by_status']['مكتمل'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">قيد الانتظار</span>
                                <span class="info-box-number">{{ $stats['by_status']['قيد_الانتظار'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fas fa-times-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">ملغي/مرفوض</span>
                                <span class="info-box-number">{{ ($stats['by_status']['ملغي'] ?? 0) + ($stats['by_status']['مرفوض'] ?? 0) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-primary"><i class="fas fa-money-bill"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">إجمالي المبيعات</span>
                                <span class="info-box-number">{{ number_format($stats['total_amount'], 2) }} ريال</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-info"><i class="fas fa-truck"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">إجمالي رسوم التوصيل</span>
                                <span class="info-box-number">{{ number_format($stats['total_delivery_fee'], 2) }} ريال</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-chart-line"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">متوسط قيمة الطلب</span>
                                <span class="info-box-number">{{ number_format($stats['avg_order_value'], 2) }} ريال</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">توزيع الطلبات حسب الحالة</h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">توزيع الطلبات حسب طريقة الدفع</h5>
            </div>
            <div class="card-body">
                <canvas id="paymentChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-warning">
                <h5 class="card-title mb-0">الطلبات حسب الفترة</h5>
            </div>
            <div class="card-body">
                <canvas id="timelineChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">نتائج التقرير</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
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
                                <td>
                                    <a href="{{ route('admin.stores.show', $order->grocery->id) }}">
                                        {{ $order->grocery->store_name ?? '—' }}
                                    </a>
                                </td>
                                <td>{{ $order->grocery->owner->full_name ?? '—' }}</td>
                                <td>{{ number_format($order->total_amount, 2) }} ريال</td>
                                <td>{{ number_format($order->delivery_fee, 2) }} ريال</td>
                                <td>{{ number_format($order->total_amount + $order->delivery_fee, 2) }} ريال</td>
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
                </div>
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
    @if(request()->has('date_from') || request()->has('date_to'))
    // رسم بياني لحالات الطلبات
    var statusCtx = document.getElementById('statusChart').getContext('2d');
    var statusChart = new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: [
                @foreach($stats['by_status'] as $status => $count)
                    '{{ $status }}',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach($stats['by_status'] as $count)
                        {{ $count }},
                    @endforeach
                ],
                backgroundColor: ['#28a745', '#ffc107', '#17a2b8', '#dc3545', '#6c757d']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    
    // رسم بياني لطرق الدفع
    var paymentCtx = document.getElementById('paymentChart').getContext('2d');
    var paymentChart = new Chart(paymentCtx, {
        type: 'doughnut',
        data: {
            labels: [
                @foreach($stats['by_payment_method'] as $method)
                    '{{ $method["method"] }}',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach($stats['by_payment_method'] as $method)
                        {{ $method['count'] }},
                    @endforeach
                ],
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#17a2b8']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    
    // رسم بياني زمني
    var timelineCtx = document.getElementById('timelineChart').getContext('2d');
    var timelineChart = new Chart(timelineCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($orders->groupBy(function($order) {
                return $order->created_at->format('Y-m-d');
            })->keys()->toArray()) !!},
            datasets: [
                {
                    label: 'عدد الطلبات',
                    data: {!! json_encode($orders->groupBy(function($order) {
                        return $order->created_at->format('Y-m-d');
                    })->map->count()->values()->toArray()) !!},
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    yAxisID: 'y'
                },
                {
                    label: 'إجمالي المبيعات',
                    data: {!! json_encode($orders->groupBy(function($order) {
                        return $order->created_at->format('Y-m-d');
                    })->map(function($group) {
                        return $group->sum('total_amount');
                    })->values()->toArray()) !!},
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'عدد الطلبات'
                    }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'المبيعات (ريال)'
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
    @endif
});
</script>
@endpush