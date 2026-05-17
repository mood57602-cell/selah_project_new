@extends('admin.layouts.master')

@section('title', 'سجل التوصيلات')
@section('page-title', 'سجل التوصيلات المكتملة')

@section('content')
<!-- Filter Card -->
<div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden mb-6">
    <div class="p-4 border-b border-secondary-200 dark:border-secondary-700">
        <h3 class="font-bold text-secondary-800 dark:text-white">فلترة السجل</h3>
    </div>
    <div class="p-4">
        <form method="GET" action="{{ route('admin.deliveries.history') }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">من تاريخ</label>
                    <input type="date" name="date_from" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white" value="{{ request('date_from') }}">
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">إلى تاريخ</label>
                    <input type="date" name="date_to" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white" value="{{ request('date_to') }}">
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">مندوب التوصيل</label>
                    <select name="delivery_man_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white">
                        <option value="">الكل</option>
                        @foreach($deliveryMen ?? [] as $man)
                            <option value="{{ $man->id }}" {{ request('delivery_man_id') == $man->id ? 'selected' : '' }}>
                                {{ $man->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-search"></i>
                        بحث
                    </button>
                    <a href="{{ route('admin.deliveries.history') }}" class="px-4 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-lg hover:bg-secondary-300 dark:hover:bg-secondary-600 transition-all flex items-center gap-2">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- History Table -->
<div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
        <h5 class="font-bold text-white">التوصيلات المكتملة</h5>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الطلب</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">مندوب التوصيل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">العميل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">عنوان التوصيل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">تاريخ الاستلام</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">تاريخ التسليم</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden xl:table-cell">الوقت المستغرق</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deliveries as $delivery)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">#{{ $delivery->id }}</td>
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
                    <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400 hidden md:table-cell">
                        {{ $delivery->order->grocery->owner->full_name ?? '—' }}
                    </td>
                    <td class="px-4 py-3 text-secondary-500 text-sm hidden lg:table-cell max-w-[200px] truncate">
                        {{ $delivery->order->delivery_address ?? '—' }}
                    </td>
                    <td class="px-4 py-3 text-secondary-500 text-sm hidden lg:table-cell">
                        {{ $delivery->picked_up_at ? $delivery->picked_up_at->format('Y-m-d H:i') : '—' }}
                    </td>
                    <td class="px-4 py-3 text-secondary-500 text-sm hidden lg:table-cell">
                        {{ $delivery->delivered_at ? $delivery->delivered_at->format('Y-m-d H:i') : '—' }}
                    </td>
                    <td class="px-4 py-3 hidden xl:table-cell">
                        @if($delivery->picked_up_at && $delivery->delivered_at)
                            @php
                                $minutes = $delivery->picked_up_at->diffInMinutes($delivery->delivered_at);
                                $hours = floor($minutes / 60);
                                $mins = $minutes % 60;
                            @endphp
                            <span class="inline-flex px-2 py-1 bg-secondary-100 dark:bg-secondary-700 rounded-full text-xs">
                                {{ $hours > 0 ? $hours . ' ساعة ' : '' }}{{ $mins }} دقيقة
                            </span>
                        @else
                            <span class="text-secondary-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.deliveries.show', $delivery->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white flex items-center justify-center transition-all" title="عرض">
                            <i class="fas fa-eye text-sm"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-4 py-12 text-center text-secondary-500">
                        <i class="fas fa-history fa-3x opacity-30 mb-3 block"></i>
                        لا توجد توصيلات مكتملة
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700">
        {{ $deliveries->withQueryString()->links() }}
    </div>
</div>
@endsection