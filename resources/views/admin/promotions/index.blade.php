@extends('admin.layouts.master')

@section('title', 'الإعلانات الترويجية')
@section('page-title', 'الإعلانات الترويجية')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('admin.promotions.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
        <i class="fas fa-plus-circle"></i>
        <span class="hidden sm:inline">إعلان جديد</span>
    </a>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-500 to-indigo-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي الإعلانات</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-ad text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إعلانات نشطة حالياً</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['active']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-play-circle text-white text-lg"></i>
                </div>
            </div>
            <div class="mt-2">
                <div class="w-full h-1 bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-white rounded-full" style="width: {{ $stats['total'] > 0 ? ($stats['active'] / $stats['total'] * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">في انتظار الدفع</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['pending_payment']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-purple-500 to-purple-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي المبالغ</p>
                    <p class="text-xl font-bold text-white">{{ number_format($stats['total_amount'], 0) }}</p>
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
                <h5 class="font-bold text-secondary-800 dark:text-white">فلترة الإعلانات</h5>
                <small class="text-secondary-500">{{ $promotions->total() }} إعلان متاح</small>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 bg-primary-500 text-white text-sm rounded-full">{{ $promotions->total() }}</span>
            <i class="fas fa-chevron-up text-secondary-500"></i>
        </div>
    </div>
    
    <div class="collapse show p-4 border-t border-secondary-200 dark:border-secondary-700" id="filterCollapse">
        <form method="GET" action="{{ route('admin.promotions.index') }}" id="filterForm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">حالة الدفع</label>
                    <select name="payment_status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        <option value="مدفوع" {{ request('payment_status') == 'مدفوع' ? 'selected' : '' }}>مدفوع</option>
                        <option value="غير_مدفوع" {{ request('payment_status') == 'غير_مدفوع' ? 'selected' : '' }}>غير مدفوع</option>
                        <option value="معلق" {{ request('payment_status') == 'معلق' ? 'selected' : '' }}>معلق</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">الموضع</label>
                    <select name="position" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        <option value="top" {{ request('position') == 'top' ? 'selected' : '' }}>أعلى الصفحة</option>
                        <option value="middle" {{ request('position') == 'middle' ? 'selected' : '' }}>وسط الصفحة</option>
                        <option value="bottom" {{ request('position') == 'bottom' ? 'selected' : '' }}>أسفل الصفحة</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">بحث</label>
                    <input type="text" name="search" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" placeholder="عنوان الإعلان..." value="{{ request('search') }}">
                </div>
                
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-search"></i> بحث
                    </button>
                    <a href="{{ route('admin.promotions.index') }}" class="px-5 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-lg hover:bg-secondary-300 transition-all">
                        <i class="fas fa-redo-alt"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Promotions Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden xl:table-cell">الصورة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">العنوان</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">المحل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">الموضع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">الفترة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">حالة الدفع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($promotions as $promotion)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">{{ $loop->iteration + ($promotions->currentPage() - 1) * $promotions->perPage() }}</td>
                    <td class="px-4 py-3 hidden xl:table-cell">
                        @if($promotion->image_url)
                            <img src="{{ $promotion->image_url }}" alt="إعلان" class="w-12 h-12 rounded-lg object-cover">
                        @else
                            <div class="w-12 h-12 bg-secondary-100 dark:bg-secondary-700 rounded-lg flex items-center justify-center">
                                <i class="fas fa-image text-secondary-400 text-lg"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-semibold text-secondary-800 dark:text-white">{{ $promotion->title }}</div>
                        <div class="text-xs text-secondary-500 block md:hidden">{{ $promotion->store->store_name }}</div>
                        @if($promotion->is_currently_active)
                            <span class="inline-flex items-center gap-1 mt-1 px-1.5 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                <span class="w-1 h-1 rounded-full bg-emerald-500"></span> نشط
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <a href="{{ route('admin.stores.show', $promotion->store_id) }}" class="text-primary-600 hover:text-primary-700">
                            {{ $promotion->store->store_name }}
                        </a>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        @if($promotion->position == 'top')
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                <i class="fas fa-arrow-up"></i> أعلى
                            </span>
                        @elseif($promotion->position == 'middle')
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                <i class="fas fa-arrows-alt-h"></i> وسط
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">
                                <i class="fas fa-arrow-down"></i> أسفل
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <div class="text-xs">
                            <div>{{ $promotion->start_date->format('d/m/Y') }}</div>
                            <div class="text-secondary-400">→</div>
                            <div>{{ $promotion->end_date->format('d/m/Y') }}</div>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $paymentClasses = [
                                'مدفوع' => 'bg-emerald-100 text-emerald-700',
                                'غير_مدفوع' => 'bg-rose-100 text-rose-700',
                                'معلق' => 'bg-amber-100 text-amber-700',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $paymentClasses[$promotion->payment_status] ?? 'bg-secondary-100' }}">
                            @if($promotion->payment_status == 'مدفوع')
                                <i class="fas fa-check-circle text-xs"></i> مدفوع
                            @elseif($promotion->payment_status == 'غير_مدفوع')
                                <i class="fas fa-times-circle text-xs"></i> غير مدفوع
                            @else
                                <i class="fas fa-clock text-xs"></i> معلق
                            @endif
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="font-semibold text-secondary-800">{{ number_format($promotion->amount, 0) }}</span>
                        <span class="text-xs text-secondary-400">ريال</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.promotions.show', $promotion->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('admin.promotions.edit', $promotion->id) }}" class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تعديل">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            @if($promotion->payment_status != 'مدفوع')
                                <button onclick="updatePaymentStatus({{ $promotion->id }})" class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/30 text-purple-600 hover:bg-purple-500 hover:text-white transition-all" title="تحديث حالة الدفع">
                                    <i class="fas fa-credit-card text-sm"></i>
                                </button>
                            @endif
                            <button onclick="toggleActive({{ $promotion->id }})" class="w-8 h-8 rounded-lg {{ $promotion->is_currently_active ? 'bg-secondary-100 text-secondary-600 hover:bg-secondary-500' : 'bg-emerald-100 text-emerald-600 hover:bg-emerald-500' }} hover:text-white transition-all" title="{{ $promotion->is_currently_active ? 'تعطيل' : 'تفعيل' }}">
                                <i class="fas {{ $promotion->is_currently_active ? 'fa-stop' : 'fa-play' }} text-sm"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-4 py-12 text-center">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-ad text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد إعلانات ترويجية</h5>
                            <p class="text-secondary-500 text-sm mt-1">ابدأ بإنشاء حملتك الترويجية الأولى</p>
                            <a href="{{ route('admin.promotions.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                                <i class="fas fa-plus-circle"></i> إعلان جديد
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($promotions->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            عرض {{ $promotions->firstItem() }} - {{ $promotions->lastItem() }} من {{ $promotions->total() }} إعلان
        </div>
        <div>
            {{ $promotions->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-md mx-4">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">تحديث حالة الدفع</h5>
            <button onclick="closePaymentModal()" class="text-secondary-400 hover:text-secondary-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="paymentForm" method="POST" class="p-4">
            @csrf
            <div class="mb-4">
                <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-2">حالة الدفع</label>
                <select name="payment_status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" required>
                    <option value="مدفوع">مدفوع</option>
                    <option value="غير_مدفوع">غير مدفوع</option>
                    <option value="معلق">معلق</option>
                </select>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closePaymentModal()" class="px-4 py-2 bg-secondary-200 rounded-lg">إلغاء</button>
                <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-lg">تحديث</button>
            </div>
        </form>
    </div>
</div>

<!-- Toggle Form -->
<form id="toggle-form" method="POST" class="hidden">
    @csrf
</form>

<script>
let currentPromotionId = null;

$(document).ready(function() {
    // Filter collapse
    $('[data-toggle="collapse"]').on('click', function() {
        $('#filterCollapse').slideToggle();
        $(this).find('.fa-chevron-up, .fa-chevron-down').toggleClass('fa-chevron-up fa-chevron-down');
    });
});

function updatePaymentStatus(promotionId) {
    currentPromotionId = promotionId;
    $('#paymentForm').attr('action', '{{ url("admin/promotions") }}/' + promotionId + '/payment-status');
    $('#paymentModal').removeClass('hidden');
}

function closePaymentModal() {
    $('#paymentModal').addClass('hidden');
    currentPromotionId = null;
}

function toggleActive(promotionId) {
    confirmDialog('تغيير حالة الإعلان', 'هل أنت متأكد من تغيير حالة هذا الإعلان؟').then((result) => {
        if (result.isConfirmed) {
            $('#toggle-form').attr('action', '{{ url("admin/promotions") }}/' + promotionId + '/toggle');
            $('#toggle-form').submit();
        }
    });
}

// Close modal on outside click
$('#paymentModal').on('click', function(e) {
    if (e.target === this) closePaymentModal();
});
</script>
@endsection