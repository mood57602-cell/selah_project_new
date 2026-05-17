@extends('admin.layouts.master')

@section('title', 'تفاصيل المتجر')
@section('page-title', 'تفاصيل المتجر')

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.stores.edit', $store->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-edit"></i>
        تعديل
    </a>
    <div class="relative">
        <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 border border-primary-500 text-primary-600 hover:bg-primary-50 rounded-xl transition-all" data-dropdown-toggle="store-dropdown">
            <i class="fas fa-ellipsis-v"></i>
        </button>
        <div class="absolute left-0 mt-2 w-48 bg-white dark:bg-secondary-800 rounded-xl shadow-lg border border-secondary-200 z-50 hidden" id="store-dropdown">
            <a href="{{ route('admin.stores.products', $store->id) }}" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-100">
                <i class="fas fa-box"></i> المنتجات
            </a>
            <a href="{{ route('admin.stores.orders', $store->id) }}" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-100">
                <i class="fas fa-shopping-cart"></i> الطلبات
            </a>
            <a href="{{ route('admin.stores.invoices', $store->id) }}" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-100">
                <i class="fas fa-file-invoice"></i> الفواتير
            </a>
            <div class="border-t border-secondary-200 my-1"></div>
            <a href="{{ route('admin.stores.index') }}" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-100">
                <i class="fas fa-arrow-right"></i> العودة للقائمة
            </a>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Store Header -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden mb-6">
    <div class="h-32 bg-gradient-to-r from-primary-500 to-primary-600"></div>
    <div class="px-6 pb-6 relative">
        <div class="flex flex-col sm:flex-row items-center gap-6 -mt-16">
            <div class="w-28 h-28 rounded-2xl flex items-center justify-center text-3xl font-bold text-white shadow-lg" style="background: linear-gradient(135deg, {{ rand_color() }}, {{ rand_color() }})">
                <i class="fas {{ $store->store_type == 'تاجر' ? 'fa-truck' : 'fa-shopping-basket' }}"></i>
            </div>
            <div class="flex-1 text-center sm:text-right">
                <h1 class="text-2xl font-bold text-secondary-800 dark:text-white">{{ $store->store_name }}</h1>
                <div class="flex flex-wrap gap-2 justify-center sm:justify-start mt-2">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm {{ $store->store_type == 'تاجر' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700' }}">
                        <i class="fas {{ $store->store_type == 'تاجر' ? 'fa-truck' : 'fa-shopping-basket' }}"></i>
                        {{ $store->store_type == 'تاجر' ? 'تاجر' : 'بقالة' }}
                    </span>
                    @if($store->is_approved)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm bg-emerald-100 text-emerald-700">
                            <i class="fas fa-check-circle"></i> موافق
                            @if($store->approvedBy)
                                <small class="text-emerald-500">بواسطة {{ $store->approvedBy->name }}</small>
                            @endif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm bg-amber-100 text-amber-700">
                            <i class="fas fa-clock"></i> في انتظار الموافقة
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm bg-secondary-100 text-secondary-600">
                        <i class="fas fa-calendar-alt"></i> عضو منذ {{ $store->created_at->format('M Y') }}
                    </span>
                </div>
                <div class="flex flex-wrap gap-4 justify-center sm:justify-start mt-3 text-sm text-secondary-500">
                    <span><i class="fas fa-box ml-1"></i> {{ $stats['total_products'] }} منتج</span>
                    <span><i class="fas fa-shopping-cart ml-1"></i> {{ $stats['total_orders'] }} طلب</span>
                    <span><i class="fas fa-check-circle ml-1"></i> {{ $stats['available_products'] }} متوفر</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Address Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-info-500 to-info-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-map-marker-alt"></i>
                    الموقع والعنوان
                </h5>
            </div>
            <div class="p-5">
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-map-pin text-secondary-400 mt-1 w-5"></i>
                        <div>
                            <span class="text-secondary-500 text-sm">العنوان بالكامل</span>
                            <p class="text-secondary-800 dark:text-white">{{ $store->address }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fas fa-location-dot text-secondary-400 mt-1 w-5"></i>
                        <div>
                            <span class="text-secondary-500 text-sm">الإحداثيات</span>
                            <p class="font-mono text-secondary-800 dark:text-white" dir="ltr">{{ $store->latitude }}, {{ $store->longitude }}</p>
                            <a href="https://www.google.com/maps?q={{ $store->latitude }},{{ $store->longitude }}" target="_blank" class="text-primary-600 text-sm hover:underline inline-flex items-center gap-1 mt-1">
                                عرض على الخريطة <i class="fas fa-external-link-alt text-xs"></i>
                            </a>
                        </div>
                    </div>
                    @if($store->area)
                    <div class="flex items-start gap-3">
                        <i class="fas fa-globe text-secondary-400 mt-1 w-5"></i>
                        <div>
                            <span class="text-secondary-500 text-sm">المنطقة</span>
                            <p class="text-secondary-800 dark:text-white">{{ $store->area->name }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @if($store->latitude && $store->longitude)
            <div id="storeMap" class="w-full h-64"></div>
            @endif
        </div>
        
        <!-- Owner Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-user-circle"></i>
                    معلومات المالك
                </h5>
            </div>
            <div class="p-5">
                <div class="flex items-center gap-4 pb-4 border-b border-secondary-100">
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center text-white text-xl font-bold" style="background: linear-gradient(135deg, {{ rand_color() }}, {{ rand_color() }})">
                        {{ substr($store->owner->full_name, 0, 1) }}
                    </div>
                    <div>
                        <h6 class="font-bold text-secondary-800 dark:text-white">{{ $store->owner->full_name }}</h6>
                        <p class="text-sm text-secondary-500">{{ $store->owner->role == 'مدير' ? 'مدير' : ($store->owner->role == 'دعم' ? 'دعم' : 'مالك محل') }}</p>
                    </div>
                </div>
                <div class="space-y-3 mt-4">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-phone-alt text-secondary-400 w-5"></i>
                        <span dir="ltr">{{ $store->owner->phone }}</span>
                    </div>
                    @if($store->owner->email)
                    <div class="flex items-center gap-3">
                        <i class="fas fa-envelope text-secondary-400 w-5"></i>
                        <span>{{ $store->owner->email }}</span>
                    </div>
                    @endif
                    <div class="flex items-center gap-3">
                        <i class="fas fa-calendar-alt text-secondary-400 w-5"></i>
                        <span>تسجيل: {{ $store->owner->created_at->format('Y/m/d') }}</span>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.users.show', $store->owner->id) }}" class="inline-flex items-center gap-1 text-primary-600 hover:underline text-sm">
                        عرض ملف المالك <i class="fas fa-arrow-left text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Stats Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-line"></i>
                    إحصائيات سريعة
                </h5>
            </div>
            <div class="p-5 space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">إجمالي المنتجات</span>
                    <span class="font-bold text-primary-600">{{ number_format($stats['total_products']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">منتجات متوفرة</span>
                    <span class="font-bold text-emerald-600">{{ number_format($stats['available_products']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">إجمالي الطلبات</span>
                    <span class="font-bold text-primary-600">{{ number_format($stats['total_orders']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">طلبات معلقة</span>
                    <span class="font-bold text-amber-600">{{ number_format($stats['pending_orders']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">طلبات مكتملة</span>
                    <span class="font-bold text-emerald-600">{{ number_format($stats['completed_orders']) }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Recent Products -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600 flex justify-between items-center">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-boxes"></i>
                    آخر المنتجات
                </h5>
                <a href="{{ route('admin.stores.products', $store->id) }}" class="text-white text-sm hover:underline flex items-center gap-1">
                    عرض الكل
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
            </div>
            <div class="divide-y divide-secondary-100">
                @forelse($recentProducts as $product)
                <div class="p-4 hover:bg-secondary-50 transition-all">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h6 class="font-semibold text-secondary-800 dark:text-white">{{ $product->name }}</h6>
                            <p class="text-sm text-primary-600">{{ number_format($product->price, 2) }} ريال</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($product->is_available)
                                <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded-full text-xs">متوفر</span>
                            @else
                                <span class="px-2 py-0.5 bg-rose-100 text-rose-700 rounded-full text-xs">غير متوفر</span>
                            @endif
                            @if($product->offers()->exists())
                                <span class="px-2 py-0.5 bg-amber-100 text-amber-700 rounded-full text-xs">
                                    <i class="fas fa-tag"></i> عرض
                                </span>
                            @endif
                            <a href="{{ route('admin.products.show', $product->id) }}" class="text-info-600 hover:text-info-700">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-secondary-500">
                    <i class="fas fa-box-open fa-3x opacity-30 mb-3 block"></i>
                    <p>لا توجد منتجات</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- Recent Orders -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600 flex justify-between items-center">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-shopping-cart"></i>
                    آخر الطلبات
                </h5>
                <a href="{{ route('admin.stores.orders', $store->id) }}" class="text-white text-sm hover:underline flex items-center gap-1">
                    عرض الكل
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
            </div>
            <div class="divide-y divide-secondary-100">
                @forelse($recentOrders as $order)
                <div class="p-4 hover:bg-secondary-50 transition-all">
                    <div class="flex flex-wrap justify-between items-center gap-3">
                        <div>
                            <span class="font-semibold text-primary-600">#{{ $order->id }}</span>
                            <p class="text-sm text-secondary-600">{{ $order->grocery->store_name ?? '—' }}</p>
                        </div>
                        <div>
                            <span class="font-semibold text-secondary-800">{{ number_format($order->total_amount, 2) }} ريال</span>
                        </div>
                        <div>
                            @php
                                $orderStatusColors = [
                                    'قيد_الانتظار' => 'bg-amber-100 text-amber-700',
                                    'قيد_المعالجة' => 'bg-sky-100 text-sky-700',
                                    'مكتمل' => 'bg-emerald-100 text-emerald-700',
                                    'ملغي' => 'bg-rose-100 text-rose-700'
                                ];
                            @endphp
                            <span class="inline-flex px-2 py-1 rounded-full text-xs {{ $orderStatusColors[$order->status] ?? 'bg-secondary-100' }}">
                                {{ $order->status }}
                            </span>
                        </div>
                        <div>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-info-600 hover:text-info-700">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-secondary-500">
                    <i class="fas fa-shopping-cart fa-3x opacity-30 mb-3 block"></i>
                    <p>لا توجد طلبات</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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
    
    // Map
    @if($store->latitude && $store->longitude)
    if (document.getElementById('storeMap')) {
        var map = L.map('storeMap').setView([{{ $store->latitude }}, {{ $store->longitude }}], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        L.marker([{{ $store->latitude }}, {{ $store->longitude }}], {
            icon: L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            })
        }).addTo(map).bindPopup('{{ $store->store_name }}');
    }
    @endif
});

function rand_color() {
    const colors = ['#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316', '#f59e0b', '#10b981', '#06b6d4', '#3b82f6'];
    return colors[Math.floor(Math.random() * colors.length)];
}
</script>
@endpush
@endsection