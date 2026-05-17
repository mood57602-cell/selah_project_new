@extends('admin.layouts.master')

@section('title', 'إدارة الطلبات')
@section('page-title', 'الطلبات')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('admin.orders.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
        <i class="fas fa-plus-circle"></i>
        <span class="hidden sm:inline">طلب جديد</span>
    </a>
    
    <div class="relative">
        <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 border border-primary-500 text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-xl transition-all duration-300" id="exportDropdownBtn">
            <i class="fas fa-download"></i>
            <i class="fas fa-chevron-down text-xs"></i>
        </button>
        <div class="absolute left-0 mt-2 w-64 bg-white dark:bg-secondary-800 rounded-xl shadow-xl border border-secondary-200 dark:border-secondary-700 z-50 hidden" id="exportDropdownMenu">
            <div class="p-3 border-b border-secondary-200 dark:border-secondary-700">
                <h6 class="font-semibold text-secondary-700 dark:text-secondary-300">تصدير البيانات</h6>
            </div>
            <div class="p-2">
                <button onclick="exportOrders('excel')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-excel text-emerald-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">تصدير Excel</span>
                        <small class="text-secondary-400 text-xs">تقرير مفصّل</small>
                    </div>
                </button>
                <button onclick="exportOrders('pdf')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-rose-50 dark:bg-rose-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-pdf text-rose-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">تصدير PDF</span>
                        <small class="text-secondary-400 text-xs">جاهز للطباعة</small>
                    </div>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-500 to-indigo-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي الطلبات</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">قيد الانتظار</p>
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
                    <p class="text-white/70 text-xs">قيد المعالجة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['processing']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-cogs text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">مكتملة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['completed']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-rose-500 to-rose-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">ملغية/مرفوضة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format(($stats['cancelled'] ?? 0) + ($stats['rejected'] ?? 0)) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-times-circle text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-purple-500 to-purple-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي المبيعات</p>
                    <p class="text-xl font-bold text-white">{{ number_format($stats['total_amount'] ?? 0, 0) }}</p>
                    <p class="text-xs text-white/50">ريال</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-money-bill text-white text-lg"></i>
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
                <h5 class="font-bold text-secondary-800 dark:text-white">فلتر البحث المتقدم</h5>
                <small class="text-secondary-500">{{ $orders->total() }} طلب متاح</small>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 bg-primary-500 text-white text-sm rounded-full">{{ $orders->total() }}</span>
            <i class="fas fa-chevron-up text-secondary-500"></i>
        </div>
    </div>
    
    <div class="collapse show p-4 border-t border-secondary-200 dark:border-secondary-700" id="filterCollapse">
        <form method="GET" action="{{ route('admin.orders.index') }}" id="filterForm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">حالة الطلب</label>
                    <select name="status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">كل الحالات</option>
                        <option value="قيد_الانتظار" {{ request('status') == 'قيد_الانتظار' ? 'selected' : '' }}>قيد الانتظار</option>
                        <option value="قيد_المعالجة" {{ request('status') == 'قيد_المعالجة' ? 'selected' : '' }}>قيد المعالجة</option>
                        <option value="مكتمل" {{ request('status') == 'مكتمل' ? 'selected' : '' }}>مكتمل</option>
                        <option value="ملغي" {{ request('status') == 'ملغي' ? 'selected' : '' }}>ملغي</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">طريقة الدفع</label>
                    <select name="payment_method_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        @foreach($paymentMethods as $method)
                            <option value="{{ $method->id }}" {{ request('payment_method_id') == $method->id ? 'selected' : '' }}>{{ $method->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">حالة الدفع</label>
                    <select name="payment_status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        <option value="بانتظار_الدفع" {{ request('payment_status') == 'بانتظار_الدفع' ? 'selected' : '' }}>بانتظار الدفع</option>
                        <option value="مدفوع" {{ request('payment_status') == 'مدفوع' ? 'selected' : '' }}>مدفوع</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">المتجر</label>
                    <select name="store_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">كل المتاجر</option>
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}" {{ request('store_id') == $store->id ? 'selected' : '' }}>{{ $store->store_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">من تاريخ</label>
                    <input type="date" name="date_from" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" value="{{ request('date_from') }}">
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">إلى تاريخ</label>
                    <input type="date" name="date_to" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" value="{{ request('date_to') }}">
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">بحث</label>
                    <div class="relative">
                        <i class="fas fa-search absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400"></i>
                        <input type="text" name="search" class="w-full pr-10 pl-4 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" placeholder="رقم الطلب، اسم المتجر..." value="{{ request('search') }}">
                    </div>
                </div>
            </div>
            
            <div class="flex gap-2 mt-4">
                <button type="submit" class="px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center gap-2">
                    <i class="fas fa-search"></i> بحث
                </button>
                <a href="{{ route('admin.orders.index') }}" class="px-5 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-lg hover:bg-secondary-300 transition-all">
                    <i class="fas fa-redo-alt"></i> إعادة تعيين
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الطلب</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المتجر</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">طريقة الدفع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">حالة الدفع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">التاريخ</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3">
                        <span class="font-semibold text-primary-600">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center text-xs font-semibold text-primary-600">
                                {{ substr($order->grocery->store_name ?? 'م', 0, 1) }}
                            </div>
                            <span class="text-secondary-700 dark:text-secondary-300 text-sm">{{ $order->grocery->store_name ?? 'غير محدد' }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="font-semibold text-secondary-800 dark:text-white">{{ number_format($order->total_amount + $order->delivery_fee, 2) }}</span>
                        <span class="text-xs text-secondary-400">ريال</span>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <span class="text-sm text-secondary-600">{{ $order->paymentMethod->name ?? '—' }}</span>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $statusClasses = [
                                'قيد_الانتظار' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                'قيد_المعالجة' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                'مكتمل' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                'ملغي' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $statusClasses[$order->status] ?? 'bg-secondary-100 text-secondary-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        @if($order->payment_status == 'مدفوع')
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                <i class="fas fa-check-circle text-xs"></i> مدفوع
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">
                                <i class="fas fa-clock text-xs"></i> بانتظار الدفع
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-secondary-500 text-sm">
                        {{ $order->created_at->format('Y-m-d') }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white flex items-center justify-center transition-all" title="عرض التفاصيل">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            @if($order->status == 'قيد_الانتظار')
                                <button onclick="processOrder({{ $order->id }})" class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all" title="معالجة">
                                    <i class="fas fa-play text-sm"></i>
                                </button>
                            @endif
                            <a href="{{ route('admin.orders.timeline', $order->id) }}" class="w-8 h-8 rounded-lg bg-secondary-100 dark:bg-secondary-700 text-secondary-600 hover:bg-secondary-500 hover:text-white transition-all" title="الجدول الزمني">
                                <i class="fas fa-history text-sm"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-shopping-cart text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد طلبات</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يتم العثور على أي طلبات مطابقة لمعايير البحث</p>
                            <a href="{{ route('admin.orders.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                                <i class="fas fa-plus-circle"></i> إنشاء طلب جديد
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            عرض {{ $orders->firstItem() }} - {{ $orders->lastItem() }} من {{ $orders->total() }} طلب
        </div>
        <div>
            {{ $orders->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

<!-- Process Form -->
<form id="process-form" method="POST" class="hidden">
    @csrf
</form>

<script>
$(document).ready(function() {
    // Export dropdown
    $('#exportDropdownBtn').on('click', function(e) {
        e.stopPropagation();
        $('#exportDropdownMenu').toggleClass('hidden');
    });
    $(document).on('click', function() {
        $('#exportDropdownMenu').addClass('hidden');
    });
    
    // Filter collapse
    $('[data-toggle="collapse"]').on('click', function() {
        $('#filterCollapse').slideToggle();
        $(this).find('.fa-chevron-up, .fa-chevron-down').toggleClass('fa-chevron-up fa-chevron-down');
    });
});

function processOrder(orderId) {
    confirmDialog('تأكيد المعالجة', 'هل أنت متأكد من بدء معالجة هذا الطلب؟').then((result) => {
        if (result.isConfirmed) {
            $('#process-form').attr('action', '{{ url("admin/orders") }}/' + orderId + '/status');
            $('#process-form').append('<input type="hidden" name="status" value="قيد_المعالجة">');
            $('#process-form').submit();
        }
    });
}

function exportOrders(format) {
    const params = $('#filterForm').serialize();
    window.location.href = '{{ route("admin.orders.export") }}?format=' + format + '&' + params;
}
</script>
@endsection