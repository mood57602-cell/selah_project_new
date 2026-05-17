@extends('admin.layouts.master')

@section('title', 'منتجات المتجر')
@section('page-title', 'منتجات: ' . $store->store_name)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.stores.show', $store->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للمتجر
    </a>
    <a href="{{ route('admin.products.create', ['store_id' => $store->id]) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-plus"></i>
        إضافة منتج جديد
    </a>
</div>
@endsection

@section('content')
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
        <h5 class="font-bold text-white flex items-center gap-2">
            <i class="fas fa-box"></i>
            قائمة المنتجات
        </h5>
        <p class="text-white/80 text-sm mt-1">إدارة منتجات المتجر ({{ $store->store_name }})</p>
    </div>
    
    <!-- Filter Form -->
    <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 bg-secondary-50 dark:bg-secondary-700/30">
        <form method="GET" action="{{ route('admin.stores.products', $store->id) }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i class="fas fa-search absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400"></i>
                <input type="text" name="search" class="w-full pr-10 pl-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" placeholder="بحث باسم المنتج..." value="{{ request('search') }}">
            </div>
            <div class="w-full sm:w-48">
                <select name="is_available" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500">
                    <option value="">جميع المنتجات</option>
                    <option value="1" {{ request('is_available') == '1' ? 'selected' : '' }}>متوفر</option>
                    <option value="0" {{ request('is_available') == '0' ? 'selected' : '' }}>غير متوفر</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-search"></i> بحث
                </button>
                <a href="{{ route('admin.stores.products', $store->id) }}" class="px-5 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all">
                    <i class="fas fa-redo-alt"></i>
                </a>
            </div>
        </form>
    </div>
    
    <!-- Products Table -->
    <div class="overflow-x-auto">
        <table class="w-full min-w-[800px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المنتج</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">الوصف</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">السعر</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الكمية</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">العروض</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                    <td class="px-4 py-3 text-secondary-600">{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                <i class="fas fa-cube text-primary-500 text-sm"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-secondary-800 dark:text-white">{{ $product->name }}</div>
                                <div class="text-xs text-secondary-500 block md:hidden">{{ Str::limit($product->description ?? '—', 30) }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-secondary-500 text-sm max-w-[200px] truncate">{{ $product->description ?? '—' }}</span></td>
                    <td class="px-4 py-3">
                        <span class="font-semibold text-primary-600">{{ number_format($product->price, 2) }}</span>
                        <span class="text-xs text-secondary-400">ريال</span>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $stockClass = $product->quantity <= ($product->low_stock_threshold ?? 0) ? 'text-rose-600 font-bold' : 'text-secondary-800';
                        @endphp
                        <span class="{{ $stockClass }}">{{ number_format($product->quantity ?? 0) }}</span>
                    </td>
                    <td class="px-4 py-3">
                        @if($product->is_available)
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> متوفر
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-rose-100 text-rose-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> غير متوفر
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        @if($product->offers()->where('is_active', true)->exists())
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">
                                <i class="fas fa-tag"></i> فعال
                            </span>
                        @else
                            <span class="text-secondary-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.products.show', $product->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض">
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
                            <p class="text-secondary-500 text-sm mt-1">لم يتم إضافة أي منتجات لهذا المتجر بعد</p>
                            <a href="{{ route('admin.products.create', ['store_id' => $store->id]) }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                                <i class="fas fa-plus-circle"></i> إضافة منتج جديد
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($products->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700">
        {{ $products->withQueryString()->links() }}
    </div>
    @endif
</div>

<!-- Toggle Form -->
<form id="toggle-availability-form" method="POST" class="hidden">
    @csrf
</form>

<script>
function toggleAvailability(productId) {
    confirmDialog('تغيير حالة التوفر', 'هل أنت متأكد من تغيير حالة توفر هذا المنتج؟').then((result) => {
        if (result.isConfirmed) {
            $('#toggle-availability-form').attr('action', '{{ url("admin/products") }}/' + productId + '/toggle-availability');
            $('#toggle-availability-form').submit();
        }
    });
}
</script>
@endsection