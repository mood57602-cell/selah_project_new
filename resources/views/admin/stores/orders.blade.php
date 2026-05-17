@extends('admin.layouts.master')

@section('title', 'طلبات المتجر')
@section('page-title', 'طلبات: ' . $store->store_name)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.stores.show', $store->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للمتجر
    </a>
</div>
@endsection

@section('content')
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
        <h5 class="font-bold text-white flex items-center gap-2">
            <i class="fas fa-shopping-cart"></i>
            قائمة الطلبات
        </h5>
        <p class="text-white/80 text-sm mt-1">جميع طلبات المتجر ({{ $store->store_name }})</p>
    </div>
    
    <!-- Filter Form -->
    <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 bg-secondary-50 dark:bg-secondary-700/30">
        <form method="GET" action="{{ route('admin.stores.orders', $store->id) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-sm text-secondary-600 mb-1">الحالة</label>
                <select name="status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                    <option value="">جميع الحالات</option>
                    <option value="قيد_الانتظار" {{ request('status') == 'قيد_الانتظار' ? 'selected' : '' }}>قيد الانتظار</option>
                    <option value="قيد_المعالجة" {{ request('status') == 'قيد_المعالجة' ? 'selected' : '' }}>قيد المعالجة</option>
                    <option value="مكتمل" {{ request('status') == 'مكتمل' ? 'selected' : '' }}>مكتمل</option>
                    <option value="ملغي" {{ request('status') == 'ملغي' ? 'selected' : '' }}>ملغي</option>
                </select>
            </div>
            <div>
                <label class="block text-sm text-secondary-600 mb-1">من تاريخ</label>
                <input type="date" name="date_from" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" value="{{ request('date_from') }}">
            </div>
            <div>
                <label class="block text-sm text-secondary-600 mb-1">إلى تاريخ</label>
                <input type="date" name="date_to" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" value="{{ request('date_to') }}">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-search"></i> بحث
                </button>
                <a href="{{ route('admin.stores.orders', $store->id) }}" class="px-4 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 rounded-lg hover:bg-secondary-300 transition-all">
                    <i class="fas fa-redo-alt"></i>
                </a>
            </div>
        </form>
    </div>
    
    <!-- Orders Table -->
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الطلب</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">العميل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">إجمالي المنتجات</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رسوم التوصيل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجمالي</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">طريقة الدفع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">التاريخ</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                    <td class="px-4 py-3">
                        <span class="font-semibold text-primary-600">#{{ $order->id }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center text-xs font-bold">
                                {{ substr($order->grocery->store_name ?? 'م', 0, 1) }}
                            </div>
                            <span class="text-secondary-700 dark:text-secondary-300">{{ $order->grocery->store_name ?? '—' }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-secondary-800">{{ number_format($order->total_amount, 2) }} ريال</span></td>
                    <td class="px-4 py-3 text-secondary-600">{{ number_format($order->delivery_fee, 2) }} ريال</span></td>
                    <td class="px-4 py-3 font-semibold text-primary-600">{{ number_format($order->total_amount + $order->delivery_fee, 2) }} ريال</span></td>
                    <td class="px-4 py-3 text-secondary-600">{{ $order->paymentMethod->name ?? '—' }}</span></td>
                    <td class="px-4 py-3">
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
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-secondary-500 text-sm">{{ $order->created_at->format('Y-m-d') }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="w-8 h-8 rounded-lg bg-info-100 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض">
                            <i class="fas fa-eye text-sm"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-4 py-12 text-center">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-shopping-cart text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد طلبات</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يتم العثور على أي طلبات لهذا المتجر</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700">
        {{ $orders->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection