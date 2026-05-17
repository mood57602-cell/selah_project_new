@extends('admin.layouts.master')

@section('title', 'إدارة التوصيلات')
@section('page-title', 'التوصيلات')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('admin.deliveries.history') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg">
        <i class="fas fa-history"></i>
        <span class="hidden sm:inline">سجل التوصيلات</span>
    </a>
    <a href="{{ route('admin.deliveries.performance') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-purple-500 hover:bg-purple-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg">
        <i class="fas fa-chart-line"></i>
        <span class="hidden sm:inline">تقرير الأداء</span>
    </a>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-500 to-indigo-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي التوصيلات</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-truck text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">بانتظار</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['pending']) }}</p>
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
                    <p class="text-white/70 text-xs">تم الاستلام</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['picked_up']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-box-open text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-blue-500 to-blue-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">في الطريق</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['on_way']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-road text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">تم التسليم</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['delivered']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Card -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 mb-6 overflow-hidden">
    <div class="p-4 bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between cursor-pointer" data-toggle="collapse" data-target="#filterCollapse">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-sliders-h text-primary-500"></i>
            </div>
            <div>
                <h5 class="font-bold text-secondary-800 dark:text-white">فلترة التوصيلات</h5>
                <small class="text-secondary-500">{{ $deliveries->total() }} توصيلة متاحة</small>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 bg-primary-500 text-white text-sm rounded-full">{{ $deliveries->total() }}</span>
            <i class="fas fa-chevron-up text-secondary-500"></i>
        </div>
    </div>
    
    <div class="collapse show p-4 border-t border-secondary-200 dark:border-secondary-700" id="filterCollapse">
        <form method="GET" action="{{ route('admin.deliveries.index') }}" id="filterForm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">حالة التوصيل</label>
                    <select name="status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        <option value="بانتظار" {{ request('status') == 'بانتظار' ? 'selected' : '' }}>بانتظار</option>
                        <option value="تم_الاستلام" {{ request('status') == 'تم_الاستلام' ? 'selected' : '' }}>تم الاستلام</option>
                        <option value="في_الطريق" {{ request('status') == 'في_الطريق' ? 'selected' : '' }}>في الطريق</option>
                        <option value="تم_التسليم" {{ request('status') == 'تم_التسليم' ? 'selected' : '' }}>تم التسليم</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">مندوب التوصيل</label>
                    <select name="delivery_man_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        @foreach($deliveryMen as $man)
                            <option value="{{ $man->id }}" {{ request('delivery_man_id') == $man->id ? 'selected' : '' }}>{{ $man->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">من تاريخ</label>
                    <input type="date" name="date_from" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" value="{{ request('date_from') }}">
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">إلى تاريخ</label>
                    <input type="date" name="date_to" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" value="{{ request('date_to') }}">
                </div>
            </div>
            
            <div class="mt-4">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <i class="fas fa-search absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400"></i>
                        <input type="text" name="search" class="w-full pr-10 pl-4 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" placeholder="رقم الطلب، اسم المندوب..." value="{{ request('search') }}">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center gap-2">
                            <i class="fas fa-search"></i> بحث
                        </button>
                        <a href="{{ route('admin.deliveries.index') }}" class="px-5 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-lg hover:bg-secondary-300 transition-all">
                            <i class="fas fa-redo-alt"></i> إعادة تعيين
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Deliveries Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الطلب</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">مندوب التوصيل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">رقم المندوب</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">تاريخ الاستلام</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">تاريخ التسليم</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">تاريخ الإنشاء</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                <tr>
            </thead>
            <tbody>
                @forelse($deliveries as $delivery)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">#{{ $delivery->id }}</span></td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.orders.show', $delivery->order_id) }}" class="text-primary-600 hover:text-primary-700 font-semibold">
                            #{{ $delivery->order_id }}
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        @if($delivery->deliveryMan)
                            <a href="{{ route('admin.users.show', $delivery->deliveryMan->id) }}" class="text-secondary-800 dark:text-white hover:text-primary-600">
                                {{ $delivery->deliveryMan->full_name }}
                            </a>
                        @else
                            <span class="text-secondary-400">غير معين</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-secondary-500">{{ $delivery->delivery_man_phone ?? '—' }}</span></td>
                    <td class="px-4 py-3">
                        @php
                            $deliveryStatusClasses = [
                                'بانتظار' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                'تم_الاستلام' => 'bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-400',
                                'في_الطريق' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                'تم_التسليم' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $deliveryStatusClasses[$delivery->status] ?? 'bg-secondary-100 text-secondary-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                            @if($delivery->status == 'تم_الاستلام') تم الاستلام
                            @elseif($delivery->status == 'في_الطريق') في الطريق
                            @elseif($delivery->status == 'تم_التسليم') تم التسليم
                            @else {{ $delivery->status }}
                            @endif
                        </span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell text-secondary-500">{{ $delivery->picked_up_at ? $delivery->picked_up_at->format('Y-m-d H:i') : '—' }}</span></td>
                    <td class="px-4 py-3 hidden lg:table-cell text-secondary-500">{{ $delivery->delivered_at ? $delivery->delivered_at->format('Y-m-d H:i') : '—' }}</span></td>
                    <td class="px-4 py-3 hidden md:table-cell text-secondary-500">{{ $delivery->created_at->format('Y-m-d') }}</span></td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.deliveries.show', $delivery->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            @if($delivery->status != 'تم_التسليم')
                                <button onclick="updateStatus({{ $delivery->id }})" class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تحديث الحالة">
                                    <i class="fas fa-sync-alt text-sm"></i>
                                </button>
                            @endif
                            @if($delivery->status == 'في_الطريق')
                                <a href="{{ route('admin.deliveries.track', $delivery->id) }}" class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all" title="تتبع">
                                    <i class="fas fa-map-marked-alt text-sm"></i>
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-4 py-12 text-center">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-truck text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد توصيلات</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يتم العثور على أي توصيلات مطابقة لمعايير البحث</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($deliveries->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            عرض {{ $deliveries->firstItem() }} - {{ $deliveries->lastItem() }} من {{ $deliveries->total() }} توصيلة
        </div>
        <div>
            {{ $deliveries->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

<!-- Status Update Modal -->
<div id="statusModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-md mx-4">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">تحديث حالة التوصيل</h5>
            <button onclick="closeStatusModal()" class="text-secondary-400 hover:text-secondary-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="statusForm" method="POST" class="p-4">
            @csrf
            <div class="mb-4">
                <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-2">الحالة</label>
                <select name="status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" required>
                    <option value="بانتظار">بانتظار</option>
                    <option value="تم_الاستلام">تم الاستلام</option>
                    <option value="في_الطريق">في الطريق</option>
                    <option value="تم_التسليم">تم التسليم</option>
                </select>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeStatusModal()" class="px-4 py-2 bg-secondary-200 rounded-lg">إلغاء</button>
                <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-lg">تحديث</button>
            </div>
        </form>
    </div>
</div>

<script>
let currentDeliveryId = null;

$(document).ready(function() {
    // Filter collapse
    $('[data-toggle="collapse"]').on('click', function() {
        $('#filterCollapse').slideToggle();
        $(this).find('.fa-chevron-up, .fa-chevron-down').toggleClass('fa-chevron-up fa-chevron-down');
    });
});

function updateStatus(deliveryId) {
    currentDeliveryId = deliveryId;
    $('#statusForm').attr('action', '{{ url("admin/deliveries") }}/' + deliveryId + '/status');
    $('#statusModal').removeClass('hidden');
}

function closeStatusModal() {
    $('#statusModal').addClass('hidden');
    currentDeliveryId = null;
}

// Close modal on outside click
$('#statusModal').on('click', function(e) {
    if (e.target === this) closeStatusModal();
});
</script>
@endsection