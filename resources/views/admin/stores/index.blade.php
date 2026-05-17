@extends('admin.layouts.master')

@section('title', 'إدارة المحلات')
@section('page-title', 'المحلات التجارية والبقالات')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('admin.stores.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
        <i class="fas fa-plus-circle"></i>
        <span class="hidden sm:inline">إضافة محل جديد</span>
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
                <button onclick="exportStores('excel')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-excel text-emerald-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">تصدير Excel</span>
                        <small class="text-secondary-400 text-xs">ملف جدولي متكامل</small>
                    </div>
                </button>
                <button onclick="exportStores('pdf')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-rose-50 dark:bg-rose-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-pdf text-rose-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">تصدير PDF</span>
                        <small class="text-secondary-400 text-xs">تقرير جاهز للطباعة</small>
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
                    <p class="text-white/70 text-xs">إجمالي المحلات</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-store text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-sky-500 to-sky-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">التجار</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['merchants']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-truck text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">البقالات</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['groceries']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-shopping-basket text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">في انتظار الموافقة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['pending']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-white text-lg"></i>
                </div>
            </div>
            @if($stats['pending'] > 0)
            <div class="mt-3">
                <a href="{{ route('admin.stores.index', ['is_approved' => '0']) }}" class="text-white/80 text-xs hover:text-white flex items-center gap-1">
                    مراجعة الآن
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
            </div>
            @endif
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-purple-500 to-purple-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">موافق عليها</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['approved']) }}</p>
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
                    <p class="text-white/70 text-xs">إجمالي المنتجات</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['total_products'] ?? 0) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-boxes text-white text-lg"></i>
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
                <small class="text-secondary-500">{{ $stores->total() }} محل متاح</small>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 bg-primary-500 text-white text-sm rounded-full">{{ $stores->total() }}</span>
            <i class="fas fa-chevron-up text-secondary-500"></i>
        </div>
    </div>
    
    <div class="collapse show p-4 border-t border-secondary-200 dark:border-secondary-700" id="filterCollapse">
        <form method="GET" action="{{ route('admin.stores.index') }}" id="filterForm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">نوع المحل</label>
                    <select name="store_type" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">كل الأنواع</option>
                        <option value="تاجر" {{ request('store_type') == 'تاجر' ? 'selected' : '' }}>تاجر</option>
                        <option value="بقالة" {{ request('store_type') == 'بقالة' ? 'selected' : '' }}>بقالة</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">حالة الموافقة</label>
                    <select name="is_approved" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        <option value="1" {{ request('is_approved') == '1' ? 'selected' : '' }}>موافق</option>
                        <option value="0" {{ request('is_approved') == '0' ? 'selected' : '' }}>في انتظار</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">المنطقة</label>
                    <select name="area_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">كل المناطق</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}" {{ request('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">ترتيب حسب</label>
                    <select name="sort" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>الأحدث</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>الأقدم</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>الاسم (أ-ي)</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>الاسم (ي-أ)</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-4">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <i class="fas fa-search absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400"></i>
                        <input type="text" name="search" class="w-full pr-10 pl-4 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" placeholder="ابحث باسم المحل، اسم المالك، أو العنوان..." value="{{ request('search') }}">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center gap-2">
                            <i class="fas fa-search"></i> بحث
                        </button>
                        <a href="{{ route('admin.stores.index') }}" class="px-5 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-lg hover:bg-secondary-300 transition-all">
                            <i class="fas fa-redo-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Stores Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="p-4 bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-store-alt text-primary-500"></i>
            </div>
            <div>
                <h5 class="font-bold text-secondary-800 dark:text-white">قائمة المحلات</h5>
                <small class="text-secondary-500">
                    عرض {{ $stores->firstItem() }} - {{ $stores->lastItem() }} من {{ $stores->total() }} محل
                </small>
            </div>
        </div>
        
        <!-- Bulk Actions -->
        <div class="bulk-actions hidden items-center gap-3 bg-white dark:bg-secondary-800 rounded-full px-3 py-1 shadow-lg">
            <div class="bulk-info flex items-center gap-2">
                <i class="fas fa-check-circle text-primary-500"></i>
                <span class="selected-count text-sm font-semibold text-primary-600">0</span>
                <span class="text-secondary-500 text-sm">محل مختار</span>
            </div>
            <div class="bulk-buttons flex gap-1">
                <button class="bulk-btn w-8 h-8 rounded-lg bg-rose-100 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" onclick="bulkDelete()" title="حذف">
                    <i class="fas fa-trash-alt text-sm"></i>
                </button>
                <button class="bulk-close w-8 h-8 rounded-lg bg-secondary-100 text-secondary-600 hover:bg-secondary-500 hover:text-white transition-all" onclick="clearSelection()" title="إلغاء">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 w-12">
                        <input type="checkbox" id="selectAll" class="w-4 h-4 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                    </th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المحل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">النوع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">المالك</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">حالة الموافقة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden xl:table-cell">المنتجات</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">تاريخ التسجيل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stores as $store)
                <tr data-store-id="{{ $store->id }}" class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3">
                        <input type="checkbox" class="select-item w-4 h-4 rounded border-secondary-300 text-primary-500 focus:ring-primary-500" value="{{ $store->id }}">
                    </td>
                    <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">{{ $loop->iteration + ($stores->currentPage() - 1) * $stores->perPage() }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-sm font-bold" style="background: linear-gradient(135deg, {{ rand_color() }}, {{ rand_color() }})">
                                <i class="fas {{ $store->store_type == 'تاجر' ? 'fa-truck' : 'fa-shopping-basket' }}"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-secondary-800 dark:text-white">{{ $store->store_name }}</div>
                                <div class="text-xs text-secondary-500">{{ Str::limit($store->address, 25) }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        @if($store->store_type == 'تاجر')
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-sky-100 text-sky-700">
                                <i class="fas fa-truck"></i> تاجر
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                <i class="fas fa-shopping-basket"></i> بقالة
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <a href="{{ route('admin.users.show', $store->owner->id) }}" class="flex items-center gap-2 text-secondary-700 hover:text-primary-600">
                            <div class="w-7 h-7 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center text-xs font-bold">
                                {{ substr($store->owner->full_name, 0, 1) }}
                            </div>
                            <span>{{ Str::limit($store->owner->full_name, 15) }}</span>
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        @if($store->is_approved)
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> موافق
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> في انتظار
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden xl:table-cell text-center">
                        <span class="font-bold text-primary-600">{{ $store->products_count ?? $store->products()->count() }}</span>
                    </td>
                    <td class="px-4 py-3 text-secondary-500 text-sm hidden lg:table-cell">{{ $store->created_at->format('Y/m/d') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1 flex-wrap">
                            <a href="{{ route('admin.stores.show', $store->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white flex items-center justify-center transition-all" title="عرض التفاصيل">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('admin.stores.edit', $store->id) }}" class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تعديل">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            @if(!$store->is_approved)
                                <button onclick="approveStore({{ $store->id }})" class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all" title="موافقة">
                                    <i class="fas fa-check text-sm"></i>
                                </button>
                                <button onclick="rejectStore({{ $store->id }})" class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="رفض">
                                    <i class="fas fa-times text-sm"></i>
                                </button>
                            @endif
                            <a href="{{ route('admin.stores.products', $store->id) }}" class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/30 text-purple-600 hover:bg-purple-500 hover:text-white transition-all relative" title="المنتجات">
                                <i class="fas fa-box text-sm"></i>
                                @if(($store->products_count ?? $store->products()->count()) > 0)
                                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-primary-500 text-white text-[10px] rounded-full flex items-center justify-center">{{ $store->products_count ?? $store->products()->count() }}</span>
                                @endif
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-4 py-12 text-center">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-store-slash text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد محلات</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يتم العثور على أي محلات مطابقة لمعايير البحث</p>
                            <a href="{{ route('admin.stores.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                                <i class="fas fa-plus-circle"></i> إضافة محل جديد
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($stores->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            عرض {{ $stores->firstItem() }} - {{ $stores->lastItem() }} من {{ $stores->total() }} محل
        </div>
        <div>
            {{ $stores->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

<!-- Hidden Forms -->
<form id="approve-form" method="POST" class="hidden">
    @csrf
</form>

<script>
let selectedItems = [];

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
    
    // Select All
    $('#selectAll').on('change', function() {
        $('.select-item').prop('checked', $(this).is(':checked'));
        updateSelectedItems();
    });
    
    $('.select-item').on('change', function() {
        updateSelectedItems();
    });
    
    function updateSelectedItems() {
        selectedItems = $('.select-item:checked').map(function() { return $(this).val(); }).get();
        if (selectedItems.length > 0) {
            $('.bulk-actions').fadeIn(300);
            $('.selected-count').text(selectedItems.length);
        } else {
            $('.bulk-actions').fadeOut(300);
        }
        $('#selectAll').prop('checked', $('.select-item:checked').length === $('.select-item').length);
    }
    
    window.clearSelection = function() {
        selectedItems = [];
        $('.select-item').prop('checked', false);
        $('#selectAll').prop('checked', false);
        $('.bulk-actions').fadeOut(300);
    };
});

function approveStore(storeId) {
    confirmDialog('تأكيد الموافقة', 'هل أنت متأكد من الموافقة على هذا المحل؟').then((result) => {
        if (result.isConfirmed) {
            $('#approve-form').attr('action', '{{ url("admin/stores") }}/' + storeId + '/approve').submit();
        }
    });
}

function rejectStore(storeId) {
    confirmDialog('تأكيد الرفض', 'هل أنت متأكد من رفض هذا المحل؟').then((result) => {
        if (result.isConfirmed) {
            $('#reject-form').attr('action', '{{ url("admin/stores") }}/' + storeId + '/reject').submit();
        }
    });
}

function exportStores(format) {
    const params = $('#filterForm').serialize();
    window.location.href = '{{ route("admin.stores.export") }}?format=' + format + '&' + params;
}

function bulkDelete() {
    if (selectedItems.length === 0) return;
    confirmDialog('تأكيد الحذف الجماعي', 'هل أنت متأكد من حذف ' + selectedItems.length + ' محل؟').then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("admin.stores.bulk-delete") }}',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', ids: selectedItems },
                success: function() { location.reload(); }
            });
        }
    });
}

function rand_color() {
    const colors = ['#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316', '#f59e0b', '#10b981', '#06b6d4', '#3b82f6'];
    return colors[Math.floor(Math.random() * colors.length)];
}
</script>
@endsection