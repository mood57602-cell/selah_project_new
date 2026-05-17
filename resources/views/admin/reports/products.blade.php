@extends('admin.layouts.master')

@section('title', 'تقرير المنتجات')
@section('page-title', 'تقرير المنتجات')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">فلترة التقرير</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.reports.products') }}">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>المحل</label>
                                <select name="store_id" class="form-control">
                                    <option value="">الكل</option>
                                    @foreach($stores as $store)
                                        <option value="{{ $store->id }}" {{ request('store_id') == $store->id ? 'selected' : '' }}>
                                            {{ $store->store_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>حالة التوفر</label>
                                <select name="is_available" class="form-control">
                                    <option value="">الكل</option>
                                    <option value="1" {{ request('is_available') == '1' ? 'selected' : '' }}>متوفر</option>
                                    <option value="0" {{ request('is_available') == '0' ? 'selected' : '' }}>غير متوفر</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>بحث</label>
                                <input type="text" name="search" class="form-control" placeholder="اسم المنتج..." value="{{ request('search') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> عرض التقرير
                            </button>
                            <a href="{{ route('admin.reports.products', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success">
                                <i class="fas fa-file-excel"></i> تصدير Excel
                            </a>
                            <a href="{{ route('admin.reports.products', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> تصدير PDF
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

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
                            <span class="info-box-icon bg-info"><i class="fas fa-box"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">إجمالي المنتجات</span>
                                <span class="info-box-number">{{ $stats['total'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">منتجات متوفرة</span>
                                <span class="info-box-number">{{ $stats['available'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fas fa-times-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">منتجات غير متوفرة</span>
                                <span class="info-box-number">{{ $stats['unavailable'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-tags"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">عليها عروض</span>
                                <span class="info-box-number">{{ $stats['with_offers'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-primary"><i class="fas fa-chart-line"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">إجمالي الكميات المباعة</span>
                                <span class="info-box-number">{{ $stats['total_sold'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-money-bill"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">إجمالي الإيرادات</span>
                                <span class="info-box-number">{{ number_format($stats['total_revenue'], 2) }} ريال</span>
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
                <h5 class="card-title mb-0">أفضل 10 منتجات مبيعاً</h5>
            </div>
            <div class="card-body">
                <canvas id="topProductsChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">توزيع المنتجات حسب التوفر</h5>
            </div>
            <div class="card-body">
                <canvas id="availabilityChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-warning">
                <h5 class="card-title mb-0">أفضل 10 منتجات مبيعاً (جدول)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم المنتج</th>
                                <th>المحل</th>
                                <th>السعر</th>
                                <th>الكمية المباعة</th>
                                <th>الإيرادات</th>
                                <th>عدد الطلبات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProducts as $index => $product)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <a href="{{ route('admin.products.show', $product->id) }}">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('admin.stores.show', $product->store->id) }}">
                                        {{ $product->store->store_name }}
                                    </a>
                                </td>
                                <td>{{ number_format($product->price, 2) }} ريال</td>
                                <td>{{ $product->total_sold }}</td>
                                <td>{{ number_format($product->total_revenue, 2) }} ريال</td>
                                <td>{{ $product->orders_count }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">جميع المنتجات</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم المنتج</th>
                                <th>المحل</th>
                                <th>السعر</th>
                                <th>السعر بعد الخصم</th>
                                <th>الحالة</th>
                                <th>الكمية المباعة</th>
                                <th>الإيرادات</th>
                                <th>عليه عرض</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>
                                    <a href="{{ route('admin.products.show', $product->id) }}">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('admin.stores.show', $product->store->id) }}">
                                        {{ $product->store->store_name }}
                                    </a>
                                </td>
                                <td>{{ number_format($product->price, 2) }} ريال</td>
                                <td>{{ number_format($product->discounted_price, 2) }} ريال</td>
                                <td>
                                    @if($product->is_available)
                                        <span class="badge badge-success">متوفر</span>
                                    @else
                                        <span class="badge badge-danger">غير متوفر</span>
                                    @endif
                                </td>
                                <td>{{ $product->total_sold }}</td>
                                <td>{{ number_format($product->total_revenue, 2) }} ريال</td>
                                <td>
                                    @if($product->offers()->where('is_active', true)->exists())
                                        <span class="badge badge-success">نعم</span>
                                    @else
                                        <span class="badge badge-secondary">لا</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // رسم بياني لأفضل المنتجات
    var topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
    var topProductsChart = new Chart(topProductsCtx, {
        type: 'bar',
        data: {
            labels: [
                @foreach($topProducts as $product)
                    '{{ Str::limit($product->name, 15) }}',
                @endforeach
            ],
            datasets: [
                {
                    label: 'الكمية المباعة',
                    data: [
                        @foreach($topProducts as $product)
                            {{ $product->total_sold }},
                        @endforeach
                    ],
                    backgroundColor: 'rgba(0, 123, 255, 0.5)',
                    borderColor: '#007bff',
                    borderWidth: 1,
                    yAxisID: 'y'
                },
                {
                    label: 'الإيرادات',
                    data: [
                        @foreach($topProducts as $product)
                            {{ $product->total_revenue }},
                        @endforeach
                    ],
                    backgroundColor: 'rgba(40, 167, 69, 0.5)',
                    borderColor: '#28a745',
                    borderWidth: 1,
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
                        text: 'الكمية'
                    }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'الإيرادات (ريال)'
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
    
    // رسم بياني لتوزيع التوفر
    var availabilityCtx = document.getElementById('availabilityChart').getContext('2d');
    var availabilityChart = new Chart(availabilityCtx, {
        type: 'doughnut',
        data: {
            labels: ['متوفر', 'غير متوفر'],
            datasets: [{
                data: [{{ $stats['available'] }}, {{ $stats['unavailable'] }}],
                backgroundColor: ['#28a745', '#dc3545']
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
});
</script>
@endpush