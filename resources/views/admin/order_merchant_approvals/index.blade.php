@extends('admin.layouts.master')

@section('title', 'موافقات التجار')
@section('page-title', 'طلبات موافقة التجار على الطلبات')

@section('content')
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
        <h5 class="font-bold text-white flex items-center gap-2">
            <i class="fas fa-user-check"></i>
            قائمة طلبات موافقة التجار
        </h5>
        <p class="text-white/80 text-sm mt-1">مراجعة وإدارة موافقات التجار على الطلبات</p>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full min-w-[800px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الطلب</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المحل/التاجر</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">تمت بواسطة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">تاريخ الإنشاء</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3 text-secondary-600">{{ $item->id }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.orders.show', $item->order_id) }}" class="text-primary-600 hover:text-primary-700 font-semibold">
                            #{{ $item->order_id }}
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                <i class="fas fa-store text-emerald-500 text-sm"></i>
                            </div>
                            <span class="text-secondary-800 dark:text-white">{{ optional($item->merchantStore)->store_name ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $statusClasses = [
                                'بانتظار' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                'موافق' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                'مرفوض' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $statusClasses[$item->status] ?? 'bg-secondary-100' }}">
                            @if($item->status == 'بانتظار')
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> بانتظار
                            @elseif($item->status == 'موافق')
                                <i class="fas fa-check-circle text-xs"></i> موافق
                            @else
                                <i class="fas fa-times-circle text-xs"></i> مرفوض
                            @endif
                        </span>
                    </td>
                    <td class="px-4 py-3 text-secondary-600">{{ optional($item->approvedBy)->full_name ?? '-' }}</td>
                    <td class="px-4 py-3 hidden md:table-cell text-secondary-500 text-sm">{{ $item->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.order-merchant-approvals.show', $item->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض التفاصيل">
                            <i class="fas fa-eye text-sm"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700">
        {{ $items->links() }}
    </div>
</div>
@endsection