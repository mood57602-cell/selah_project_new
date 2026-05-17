@extends('admin.layouts.master')

@section('title', 'إدارة المنتجات')
@section('page-title', 'المنتجات')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
        <i class="fas fa-plus-circle"></i>
        <span class="hidden sm:inline">إضافة منتج جديد</span>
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
                <button onclick="exportProducts('excel')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-excel text-emerald-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">تصدير Excel</span>
                        <small class="text-secondary-400 text-xs">ملف جدولي متكامل</small>
                    </div>
                </button>
                <button onclick="exportProducts('pdf')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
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
                    <p class="text-white/70 text-xs">إجمالي المنتجات</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-box text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">منتجات متوفرة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['available']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-white text-lg"></i>
                </div>
            </div>
            <div class="mt-2">
                <div class="w-full h-1 bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-white rounded-full" style="width: {{ $stats['total'] > 0 ? ($stats['available'] / $stats['total'] * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-rose-500 to-rose-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">غير متوفرة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['unavailable']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-times-circle text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">منخفضة المخزون</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['low_stock'] ?? 0) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-purple-500 to-purple-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">عليها عروض</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['with_offers']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-tags text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-sky-500 to-sky-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">نافدة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['out_of_stock'] ?? 0) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-ban text-white text-lg"></i>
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
                <small class="text-secondary-500">{{ $products->total() }} منتج متاح</small>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 bg-primary-500 text-white text-sm rounded-full">{{ $products->total() }}</span>
            <i class="fas fa-chevron-up text-secondary-500"></i>
        </div>
    </div>
    
    <div class="collapse show p-4 border-t border-secondary-200 dark:border-secondary-700" id="filterCollapse">
        <form method="GET" action="{{ route('admin.products.index') }}" id="filterForm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">المحل</label>
                    <select name="store_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">كل المحلات</option>
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}" {{ request('store_id') == $store->id ? 'selected' : '' }}>{{ $store->store_name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">حالة التوفر</label>
                    <select name="is_available" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        <option value="1" {{ request('is_available') == '1' ? 'selected' : '' }}>متوفر</option>
                        <option value="0" {{ request('is_available') == '0' ? 'selected' : '' }}>غير متوفر</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">نوع الوحدة</label>
                    <select name="unit_type" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        <option value="وحدة" {{ request('unit_type') == 'وحدة' ? 'selected' : '' }}>وحدة</option>
                        <option value="كرتون" {{ request('unit_type') == 'كرتون' ? 'selected' : '' }}>كرتون</option>
                        <option value="كيلو" {{ request('unit_type') == 'كيلو' ? 'selected' : '' }}>كيلو</option>
                        <option value="لتر" {{ request('unit_type') == 'لتر' ? 'selected' : '' }}>لتر</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">ترتيب حسب</label>
                    <select name="sort" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>الأحدث</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>السعر (تصاعدي)</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>السعر (تنازلي)</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>الاسم (أ-ي)</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-4">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <i class="fas fa-search absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400"></i>
                        <input type="text" name="search" class="w-full pr-10 pl-4 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" placeholder="ابحث باسم المنتج، الوصف، أو اسم المحل..." value="{{ request('search') }}">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center gap-2">
                            <i class="fas fa-search"></i> بحث
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="px-5 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-lg hover:bg-secondary-300 transition-all">
                            <i class="fas fa-redo-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Quick Filters -->
            <div class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <span class="text-sm text-secondary-500 ml-2">فلاتر سريعة:</span>
                <a href="{{ route('admin.products.index', ['is_available' => '1']) }}" class="quick-filter inline-flex items-center gap-1 px-3 py-1.5 bg-secondary-100 dark:bg-secondary-700 rounded-full text-sm hover:bg-primary-500 hover:text-white transition-all {{ request('is_available') == '1' ? 'bg-primary-500 text-white' : '' }}">
                    <i class="fas fa-check-circle"></i> متوفرة
                </a>
                <a href="{{ route('admin.products.index', ['is_available' => '0']) }}" class="quick-filter inline-flex items-center gap-1 px-3 py-1.5 bg-secondary-100 dark:bg-secondary-700 rounded-full text-sm hover:bg-primary-500 hover:text-white transition-all {{ request('is_available') == '0' ? 'bg-primary-500 text-white' : '' }}">
                    <i class="fas fa-times-circle"></i> غير متوفرة
                </a>
                <a href="#" class="quick-filter inline-flex items-center gap-1 px-3 py-1.5 bg-secondary-100 dark:bg-secondary-700 rounded-full text-sm hover:bg-primary-500 hover:text-white transition-all" onclick="showLowStockProducts()">
                    <i class="fas fa-exclamation-triangle"></i> منخفضة المخزون
                    @if(($stats['low_stock'] ?? 0) > 0)
                        <span class="px-1.5 py-0.5 bg-rose-500 text-white text-xs rounded-full">{{ $stats['low_stock'] }}</span>
                    @endif
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="p-4 bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-cube text-primary-500"></i>
            </div>
            <div>
                <h5 class="font-bold text-secondary-800 dark:text-white">قائمة المنتجات</h5>
                <small class="text-secondary-500">
                    عرض {{ $products->firstItem() }} - {{ $products->lastItem() }} من {{ $products->total() }} منتج
                </small>
            </div>
        </div>
        
        <!-- View Toggle -->
        <div class="view-options flex bg-secondary-200 dark:bg-secondary-700 rounded-lg p-1">
            <button class="view-btn w-9 h-9 rounded-lg flex items-center justify-center transition-all active bg-primary-500 text-white" data-view="list" data-tooltip="عرض كقائمة">
                <i class="fas fa-list text-sm"></i>
            </button>
            <button class="view-btn w-9 h-9 rounded-lg flex items-center justify-center transition-all text-secondary-600 hover:bg-secondary-300" data-view="grid" data-tooltip="عرض كبطاقات">
                <i class="fas fa-th-large text-sm"></i>
            </button>
        </div>
    </div>

    <!-- List View -->
    <div class="view-list active overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المنتج</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">المحل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الكمية</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">السعر</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">السعر بعد الخصم</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                <i class="fas fa-cube text-primary-500"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-secondary-800 dark:text-white">{{ $product->name }}</div>
                                <div class="text-xs text-secondary-500 block md:hidden">{{ $product->store->store_name ?? '—' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        @if($product->store)
                            <a href="{{ route('admin.stores.show', $product->store->id) }}" class="text-primary-600 hover:text-primary-700">
                                {{ $product->store->store_name }}
                            </a>
                        @else
                            <span class="text-secondary-400">محذوف</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $stockClass = $product->quantity <= ($product->low_stock_threshold ?? 0) ? 'text-rose-600 font-bold' : 'text-secondary-800';
                            $stockIcon = $product->quantity <= ($product->low_stock_threshold ?? 0) ? 'fa-exclamation-triangle' : 'fa-box';
                        @endphp
                        <div class="flex items-center gap-1">
                            <i class="fas {{ $stockIcon }} text-secondary-400 text-xs"></i>
                            <span class="{{ $stockClass }}">{{ number_format($product->quantity ?? 0) }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-secondary-800 dark:text-white">{{ number_format($product->price, 2) }} ريال</span></td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        @if($product->discounted_price < $product->price)
                            <span class="text-emerald-600 font-semibold">{{ number_format($product->discounted_price, 2) }} ريال</span>
                            <span class="line-through text-secondary-400 mr-1 text-xs">{{ number_format($product->price, 2) }}</span>
                        @else
                            <span class="text-secondary-500">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex flex-col gap-1">
                            @if($product->is_available)
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> متوفر
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-rose-100 text-rose-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> غير متوفر
                                </span>
                            @endif
                            @if($product->quantity <= 0)
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-rose-100 text-rose-700">
                                    <i class="fas fa-ban text-xs"></i> نافد
                                </span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1 flex-wrap">
                            <a href="{{ route('admin.products.show', $product->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white flex items-center justify-center transition-all" title="عرض">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تعديل">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            <a href="{{ route('admin.products.offers', $product->id) }}" class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/30 text-purple-600 hover:bg-purple-500 hover:text-white transition-all relative" title="العروض">
                                <i class="fas fa-tags text-sm"></i>
                                @if($product->offers()->where('is_active', true)->count() > 0)
                                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-emerald-500 text-white text-[10px] rounded-full flex items-center justify-center">{{ $product->offers()->where('is_active', true)->count() }}</span>
                                @endif
                            </a>
                            <button onclick="toggleAvailability({{ $product->id }})" class="w-8 h-8 rounded-lg {{ $product->is_available ? 'bg-secondary-100 text-secondary-600 hover:bg-secondary-500' : 'bg-emerald-100 text-emerald-600 hover:bg-emerald-500' }} hover:text-white transition-all" title="{{ $product->is_available ? 'تعطيل' : 'تفعيل' }}">
                                <i class="fas {{ $product->is_available ? 'fa-ban' : 'fa-check-circle' }} text-sm"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-box-open text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد منتجات</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يتم العثور على أي منتجات مطابقة لمعايير البحث</p>
                            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                                <i class="fas fa-plus-circle"></i> إضافة منتج جديد
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Grid View -->
    <div class="view-grid hidden p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @forelse($products as $product)
            <div class="bg-white dark:bg-secondary-800 rounded-xl border border-secondary-200 dark:border-secondary-700 overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="relative h-24 flex items-center justify-center" style="background: linear-gradient(135deg, {{ rand_color() }}, {{ rand_color() }})">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-cube text-white text-xl"></i>
                    </div>
                    @if(!$product->is_available)
                        <span class="absolute top-2 right-2 px-2 py-0.5 bg-rose-500 text-white text-xs rounded-full">غير متوفر</span>
                    @endif
                    @if($product->quantity <= 0)
                        <span class="absolute bottom-2 right-2 px-2 py-0.5 bg-rose-500 text-white text-xs rounded-full">نافد</span>
                    @endif
                </div>
                <div class="p-4">
                    <h6 class="font-bold text-secondary-800 dark:text-white text-center">{{ $product->name }}</h6>
                    <div class="flex justify-center gap-2 mt-1">
                        <span class="text-sm text-primary-600 font-semibold">{{ number_format($product->price, 2) }} ريال</span>
                        @if($product->discounted_price < $product->price)
                            <span class="text-xs line-through text-secondary-400">{{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>
                    <div class="mt-2 text-center text-sm">
                        <span class="text-secondary-500">{{ $product->store->store_name ?? '—' }}</span>
                    </div>
                    <div class="flex items-center justify-center gap-2 mt-2">
                        <div class="flex items-center gap-1">
                            <i class="fas fa-box text-secondary-400 text-xs"></i>
                            <span class="text-sm">{{ number_format($product->quantity ?? 0) }}</span>
                        </div>
                    </div>
                    <div class="flex gap-1 justify-center mt-3 pt-3 border-t border-secondary-100 dark:border-secondary-700">
                        <a href="{{ route('admin.products.show', $product->id) }}" class="w-8 h-8 rounded-lg bg-info-100 text-info-600 hover:bg-info-500 hover:text-white flex items-center justify-center transition-all" title="عرض">
                            <i class="fas fa-eye text-sm"></i>
                        </a>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تعديل">
                            <i class="fas fa-edit text-sm"></i>
                        </a>
                        <button onclick="toggleAvailability({{ $product->id }})" class="w-8 h-8 rounded-lg {{ $product->is_available ? 'bg-secondary-100 text-secondary-600' : 'bg-emerald-100 text-emerald-600' }} hover:bg-primary-500 hover:text-white transition-all" title="{{ $product->is_available ? 'تعطيل' : 'تفعيل' }}">
                            <i class="fas {{ $product->is_available ? 'fa-ban' : 'fa-check-circle' }} text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-box-open text-3xl text-secondary-400"></i>
                </div>
                <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد منتجات</h5>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            عرض {{ $products->firstItem() }} - {{ $products->lastItem() }} من {{ $products->total() }} منتج
        </div>
        <div>
            {{ $products->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

<!-- Low Stock Alert Modal -->
<div id="lowStockModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-4xl mx-4 max-h-[80vh] overflow-y-auto">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 bg-gradient-to-r from-amber-500 to-amber-600 rounded-t-2xl flex items-center justify-between sticky top-0">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-exclamation-triangle"></i> المنتجات منخفضة المخزون
            </h5>
            <button onclick="closeLowStockModal()" class="text-white hover:text-white/80">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-4" id="lowStockProductsList">
            <div class="text-center py-8">
                <i class="fas fa-spinner fa-spin text-2xl text-primary-500"></i>
                <p class="mt-2 text-secondary-500">جاري التحميل...</p>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Forms -->
<form id="toggle-availability-form" method="POST" class="hidden">
    @csrf
</form>

<script>
let currentView = 'list';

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
    
    // View switching
    $('.view-btn').on('click', function() {
        currentView = $(this).data('view');
        $('.view-btn').removeClass('active bg-primary-500 text-white').addClass('text-secondary-600');
        $(this).addClass('active bg-primary-500 text-white');
        $('.view-list, .view-grid').addClass('hidden');
        if (currentView === 'list') $('.view-list').removeClass('hidden');
        else $('.view-grid').removeClass('hidden');
    });
});

function toggleAvailability(productId) {
    confirmDialog('تغيير حالة التوفر', 'هل أنت متأكد من تغيير حالة توفر هذا المنتج؟').then((result) => {
        if (result.isConfirmed) {
            $('#toggle-availability-form').attr('action', '{{ url("admin/products") }}/' + productId + '/toggle-availability').submit();
        }
    });
}

function exportProducts(format) {
    const params = $('#filterForm').serialize();
    window.location.href = '{{ route("admin.products.export") }}?format=' + format + '&' + params;
}

function showLowStockProducts() {
    $('#lowStockModal').removeClass('hidden');
    $.ajax({
        url: '{{ route("admin.products.low-stock") }}',
        success: function(products) {
            let html = '';
            if (products.length > 0) {
                html = `
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                                <tr class="text-right">
                                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المنتج</th>
                                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المحل</th>
                                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الكمية الحالية</th>
                                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحد الأدنى</th>
                                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                                 </tr>
                            </thead>
                            <tbody>
                `;
                products.forEach(product => {
                    html += `
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <td class="px-4 py-3">${product.name}</td>
                            <td class="px-4 py-3">${product.store?.store_name || '—'}</td>
                            <td class="px-4 py-3 font-bold text-rose-600">${product.quantity}</td>
                            <td class="px-4 py-3">${product.low_stock_threshold}</td>
                            <td class="px-4 py-3">
                                <a href="${product.edit_url}" class="text-primary-600 hover:text-primary-700">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                            </td>
                        </tr>
                    `;
                });
                html += `</tbody></table></div>`;
            } else {
                html = '<div class="text-center text-secondary-500 py-8"><i class="fas fa-check-circle fa-3x mb-3 block text-emerald-500"></i><p>لا توجد منتجات منخفضة المخزون</p></div>';
            }
            $('#lowStockProductsList').html(html);
        },
        error: function() {
            $('#lowStockProductsList').html('<div class="text-center text-danger-500 py-8"><i class="fas fa-exclamation-circle fa-3x mb-3 block"></i><p>حدث خطأ في تحميل البيانات</p></div>');
        }
    });
}

function closeLowStockModal() {
    $('#lowStockModal').addClass('hidden');
}

$('#lowStockModal').on('click', function(e) {
    if (e.target === this) closeLowStockModal();
});

function rand_color() {
    const colors = ['#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316', '#f59e0b', '#10b981', '#06b6d4', '#3b82f6'];
    return colors[Math.floor(Math.random() * colors.length)];
}
</script>
@endsection