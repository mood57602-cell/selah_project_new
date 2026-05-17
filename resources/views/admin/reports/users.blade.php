@extends('admin.layouts.master')

@section('title', 'تقرير المستخدمين')
@section('page-title', 'تقرير المستخدمين')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">فلترة التقرير</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.reports.users') }}">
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
                                <label>الدور</label>
                                <select name="role" class="form-control">
                                    <option value="">الكل</option>
                                    <option value="مدير" {{ request('role') == 'مدير' ? 'selected' : '' }}>مدير</option>
                                    <option value="دعم" {{ request('role') == 'دعم' ? 'selected' : '' }}>دعم</option>
                                    <option value="مالك_محل" {{ request('role') == 'مالك_محل' ? 'selected' : '' }}>مالك محل</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>حالة التسجيل</label>
                                <select name="registration_status" class="form-control">
                                    <option value="">الكل</option>
                                    <option value="بانتظار_الوثائق" {{ request('registration_status') == 'بانتظار_الوثائق' ? 'selected' : '' }}>بانتظار الوثائق</option>
                                    <option value="قيد_المراجعة" {{ request('registration_status') == 'قيد_المراجعة' ? 'selected' : '' }}>قيد المراجعة</option>
                                    <option value="موافق" {{ request('registration_status') == 'موافق' ? 'selected' : '' }}>موافق</option>
                                    <option value="مرفوض" {{ request('registration_status') == 'مرفوض' ? 'selected' : '' }}>مرفوض</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> عرض التقرير
                            </button>
                            <a href="{{ route('admin.reports.users', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success">
                                <i class="fas fa-file-excel"></i> تصدير Excel
                            </a>
                            <a href="{{ route('admin.reports.users', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> تصدير PDF
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if(request()->has('date_from') || request()->has('date_to') || request()->has('role') || request()->has('registration_status'))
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
                            <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">إجمالي المستخدمين</span>
                                <span class="info-box-number">{{ $stats['total'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">نشط</span>
                                <span class="info-box-number">{{ $stats['active'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">في انتظار المراجعة</span>
                                <span class="info-box-number">{{ $stats['by_status']['قيد_المراجعة'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fas fa-times-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">مرفوض</span>
                                <span class="info-box-number">{{ $stats['by_status']['مرفوض'] ?? 0 }}</span>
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
                <h5 class="card-title mb-0">توزيع المستخدمين حسب الأدوار</h5>
            </div>
            <div class="card-body">
                <canvas id="rolesChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">توزيع المستخدمين حسب حالة التسجيل</h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="300"></canvas>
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
                                <th>الاسم</th>
                                <th>رقم الهاتف</th>
                                <th>البريد</th>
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
                                <td>
                                    <a href="{{ route('admin.users.show', $user->id) }}">
                                        {{ $user->full_name }}
                                    </a>
                                </td>
                                <td>{{ $user->phone }}</td>
                                <td>{{ $user->email ?? '—' }}</td>
                                <td>{{ $user->role }}</td>
                                <td>
                                    @switch($user->registration_status)
                                        @case('موافق') <span class="badge badge-success">موافق</span> @break
                                        @case('قيد_المراجعة') <span class="badge badge-warning">قيد المراجعة</span> @break
                                        @case('مرفوض') <span class="badge badge-danger">مرفوض</span> @break
                                        @default <span class="badge badge-secondary">{{ $user->registration_status }}</span>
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
    @if(request()->has('date_from') || request()->has('date_to') || request()->has('role') || request()->has('registration_status'))
    // رسم بياني للأدوار
    var rolesCtx = document.getElementById('rolesChart').getContext('2d');
    var rolesChart = new Chart(rolesCtx, {
        type: 'pie',
        data: {
            labels: [
                @foreach($stats['by_role'] as $role => $count)
                    '{{ $role }}',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach($stats['by_role'] as $count)
                        {{ $count }},
                    @endforeach
                ],
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545']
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
    
    // رسم بياني لحالات التسجيل
    var statusCtx = document.getElementById('statusChart').getContext('2d');
    var statusChart = new Chart(statusCtx, {
        type: 'doughnut',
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
                backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#6c757d']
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
    @endif
});
</script>
@endpush