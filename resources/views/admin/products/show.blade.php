@extends('admin.layouts.master')

@section('title', 'تفاصيل المنتج')
@section('page-title', 'تفاصيل المنتج: ' . $product->name)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.products.edit', $product->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-edit"></i>
        تعديل
    </a>
    <div class="relative">
        <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 border border-primary-500 text-primary-600 hover:bg-primary-50 rounded-xl transition-all" data-dropdown-toggle="product-dropdown">
            <i class="fas fa-ellipsis-v"></i>
        </button>
        <div class="absolute left-0 mt-2 w-48 bg-white dark:bg-secondary-800 rounded-xl shadow-lg border border-secondary-200 z-50 hidden" id="product-dropdown">
            <a href="{{ route('admin.products.offers', $product->id) }}" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-100">
                <i class="fas fa-tags"></i> العروض
            </a>
            <div class="border-t border-secondary-200 my-1"></div>
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-100">
                <i class="fas fa-arrow-right"></i> العودة للقائمة
            </a>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column - Product Info -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Basic Info Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-cube"></i>
                    معلومات المنتج
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">اسم المنتج</span>
                    <span class="font-semibold text-secondary-800 dark:text-white">{{ $product->name }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">المحل</span>
                    <a href="{{ route('admin.stores.show', $product->store->id) }}" class="text-primary-600 hover:text-primary-700">
                        {{ $product->store->store_name }}
                    </a>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">السعر</span>
                    <span class="text-xl font-bold text-primary-600">{{ number_format($product->price, 2) }} <span class="text-sm">ريال</span></span>
                </div>
                @if($product->discounted_price < $product->price)
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">السعر بعد الخصم</span>
                    <span class="text-lg font-bold text-emerald-600">{{ number_format($product->discounted_price, 2) }} <span class="text-sm">ريال</span></span>
                </div>
                @endif
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">الكمية</span>
                    @php
                        $stockClass = $product->quantity <= ($product->low_stock_threshold ?? 0) ? 'text-rose-600 font-bold' : 'text-secondary-800';
                    @endphp
                    <span class="{{ $stockClass }}">{{ number_format($product->quantity ?? 0) }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">نوع الوحدة</span>
                    <span class="text-secondary-800 dark:text-white">{{ $product->unit_type ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">قطع/وحدة</span>
                    <span class="text-secondary-800 dark:text-white">{{ $product->pieces_per_unit ?? 1 }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">الحد الأدنى للطلب</span>
                    <span class="text-secondary-800 dark:text-white">{{ $product->min_order_quantity ?? 1 }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">تنبيه انخفاض المخزون</span>
                    @if(($product->low_stock_threshold ?? 0) > 0 && $product->quantity <= $product->low_stock_threshold)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">
                            <i class="fas fa-exclamation-triangle"></i> منخفض
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                            <i class="fas fa-check"></i> جيد
                        </span>
                    @endif
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">الحالة</span>
                    @if($product->is_available)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> متوفر
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-rose-100 text-rose-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> غير متوفر
                        </span>
                    @endif
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">تاريخ الإضافة</span>
                    <span class="text-secondary-600">{{ $product->created_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Sales Stats Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-line"></i>
                    إحصائيات المبيعات
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-blue-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">عدد الطلبات</p>
                        <p class="text-2xl font-bold text-secondary-800 dark:text-white">{{ number_format($stats['total_orders'] ?? $product->orderDetails()->count('order_id')) }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-box text-amber-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">الكمية المباعة</p>
                        <p class="text-2xl font-bold text-secondary-800 dark:text-white">{{ number_format($stats['total_quantity_sold'] ?? $product->orderDetails()->sum('quantity')) }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-money-bill text-primary-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">إجمالي الإيرادات</p>
                        <p class="text-2xl font-bold text-primary-600">{{ number_format($stats['total_revenue'] ?? $product->orderDetails()->sum('subtotal'), 2) }} <span class="text-sm">ريال</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Description Card -->
        @if($product->description)
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-info-500 to-info-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-align-right"></i>
                    وصف المنتج
                </h5>
            </div>
            <div class="p-5">
                <p class="text-secondary-700 dark:text-secondary-300 leading-relaxed">{{ $product->description }}</p>
            </div>
        </div>
        @endif
        
        <!-- Active Offers Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600 flex justify-between items-center">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-tags"></i>
                    العروض النشطة
                </h5>
                <a href="{{ route('admin.products.offers', $product->id) }}" class="text-white text-sm hover:underline flex items-center gap-1">
                    إدارة العروض
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
            </div>
            <div class="divide-y divide-secondary-100">
                @forelse($activeOffers as $offer)
                <div class="p-4 hover:bg-secondary-50 transition-all">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h6 class="font-semibold text-secondary-800 dark:text-white">
                                @if($offer->discount_type == 'نسبة_مئوية')
                                    خصم {{ $offer->discount_value }}%
                                @else
                                    خصم {{ number_format($offer->discount_value, 2) }} ريال
                                @endif
                            </h6>
                            <p class="text-sm text-secondary-500">
                                من {{ $offer->start_date->format('Y-m-d') }} إلى {{ $offer->end_date->format('Y-m-d') }}
                            </p>
                        </div>
                        <div>
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> نشط
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-secondary-500">
                    <i class="fas fa-tags fa-3x opacity-30 mb-3 block"></i>
                    <p>لا توجد عروض نشطة حالياً</p>
                    <a href="{{ route('admin.products.offers', $product->id) }}" class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                        <i class="fas fa-plus-circle"></i>
                        إضافة عرض
                    </a>
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- Unit Calculation Info -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-purple-500 to-purple-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-calculator"></i>
                    معلومات الوحدات والحساب
                </h5>
            </div>
            <div class="p-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="text-center p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                        <p class="text-2xl font-bold text-primary-600">{{ $product->available_units }}</p>
                        <p class="text-xs text-secondary-500">عدد الوحدات المتاحة</p>
                    </div>
                    <div class="text-center p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                        <p class="text-2xl font-bold text-primary-600">{{ $product->pieces_per_unit ?? 1 }}</p>
                        <p class="text-xs text-secondary-500">قطع لكل وحدة</p>
                    </div>
                    <div class="text-center p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                        <p class="text-2xl font-bold text-primary-600">{{ $product->min_order_quantity ?? 1 }}</p>
                        <p class="text-xs text-secondary-500">الحد الأدنى للطلب</p>
                    </div>
                </div>
                @if($product->allow_partial_unit)
                <div class="mt-4 text-center text-sm text-secondary-500">
                    <i class="fas fa-check-circle text-emerald-500"></i> يسمح ببيع أجزاء من الوحدة
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Dropdown
    $('[data-dropdown-toggle]').on('click', function() {
        const dropdownId = $(this).data('dropdown-toggle');
        $(`#${dropdownId}`).toggleClass('hidden');
    });
    $(document).on('click', function(e) {
        if (!$(e.target).closest('[data-dropdown-toggle]').length && !$(e.target).closest('[id$="-dropdown"]').length) {
            $('[id$="-dropdown"]').addClass('hidden');
        }
    });
});
</script>
@endsection