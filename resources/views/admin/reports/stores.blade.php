@extends('admin.layouts.master')

@section('title', 'تقرير المحلات')
@section('page-title', 'تقرير المحلات')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">فلترة التقرير</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.reports.stores') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>من تاريخ</label>
                                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>إلى تاريخ</label>
                                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>نوع المحل</label>
                                <select name="store_type" class="form-control">
                                    <option value="">الكل</option>
                                    <option value="تاجر" {{ request('store_type') == 'تاجر' ? 'selected' : '' }}>تاجر</option>
                                    <option value="بقالة" {{ request('store_type') == 'بقالة' ? 'selected' : '' }}>بقالة</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>المنطقة</label>
                                <select name="area_id" class="form-control">
                                    <option value="">الكل</option>
                                    @foreach($areas as $area)
                                        <option value="{{ $area->id }}" {{ request('area_id') == $area->id ? 'selected' : '' }}>
                                            {{ $area->name }}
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
                            <a href="{{ route('admin.reports.stores', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success">
                                <i class="fas fa-file-excel"></i> تصدير Excel
                            </a>
                            <a href="{{ route('admin.reports.stores', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> تصدير PDF
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if(request()->has('date_from') || request()->has('date_to') || request()->has('store_type') || request()->has('area_id'))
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
                            <span class="info-box-icon bg-info"><i class="fas fa-store"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">إجمالي المحلات</span>
                                <span class="info-box-number">{{ $stats['total'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-primary"><i class="fas fa-truck"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">التجار</span>
                                <span class="info-box-number">{{ $stats['merchants'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-shopping-basket"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">البقالات</span>
                                <span class="info-box-number">{{ $stats['groceries'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">في انتظار الموافقة</span>
                                <span class="info-box-number">{{ $stats['pending'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-info"><i class="fas fa-box"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">إجمالي المنتجات</span>
                                <span class="info-box-number">{{ $stats['total_products'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-shopping-cart"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">إجمالي الطلبات</span>
                                <span class="info-box-number">{{ $stats['total_orders'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-money-bill"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">إجمالي المبيعات</span>
                                <span class="info-box-number">{{ number_format($stats['total_sales'], 2) }} ريال</span>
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
                <h5 class="card-title mb-0">توزيع المحلات حسب النوع</h5>
            </div>
            <div class="card-body">
                <canvas id="typeChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">أفضل 10 محلات مبيعاً</h5>
            </div>
            <div class="card-body">
                <canvas id="topStoresChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-warning">
                <h5 class="card-title mb-0">نتائج التقرير</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم المحل</th>
                                <th>النوع</th>
                                <th>المالك</th>
                                <th>المنطقة</th>
                                <th>عدد المنتجات</th>
                                <th>عدد الطلبات</th>
                                <th>إجمالي المبيعات</th>
                                <th>تاريخ التسجيل</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stores as $store)
                            <tr>
                                <td>{{ $store->id }}</td>
                                <td>
                                    <a href="{{ route('admin.stores.show', $store->id) }}">
                                        {{ $store->store_name }}
                                    </a>
                                </td>
                                <td>
                                    @if($store->store_type == 'تاجر')
                                        <span class="badge badge-primary">تاجر</span>
                                    @else
                                        <span class="badge badge-success">بقالة</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.users.show', $store->owner->id) }}">
                                        {{ $store->owner->full_name }}
                                    </a>
                                </td>
                                <td>{{ $store->area->name ?? '—' }}</td>
                                <td>{{ $store->products_count }}</td>
                                <td>{{ $store->orders_count }}</td>
                                <td>{{ number_format($store->total_sales, 2) }} ريال</td>
                                <td>{{ $store->created_at->format('Y-m-d') }}</td>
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
    @if(request()->has('date_from') || request()->has('date_to') || request()->has('store_type') || request()->has('area_id'))
    // رسم بياني لأنواع المحلات
    var typeCtx = document.getElementById('typeChart').getContext('2d');
    var typeChart = new Chart(typeCtx, {
        type: 'pie',
        data: {
            labels: ['تجار', 'بقالات'],
            datasets: [{
                data: [{{ $stats['merchants'] }}, {{ $stats['groceries'] }}],
                backgroundColor: ['#007bff', '#28a745']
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
    
    // أفضل 10 محلات
    var topStoresCtx = document.getElementById('topStoresChart').getContext('2d');
    var topStoresChart = new Chart(topStoresCtx, {
        type: 'bar',
        data: {
            labels: [
                @foreach($stores->sortByDesc('total_sales')->take(10) as $store)
                    '{{ $store->store_name }}',
                @endforeach
            ],
            datasets: [{
                label: 'إجمالي المبيعات',
                data: [
                    @foreach($stores->sortByDesc('total_sales')->take(10) as $store)
                        {{ $store->total_sales }},
                    @endforeach
                ],
                backgroundColor: 'rgba(40, 167, 69, 0.5)',
                borderColor: '#28a745',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    @endif
});
</script>
@endpush