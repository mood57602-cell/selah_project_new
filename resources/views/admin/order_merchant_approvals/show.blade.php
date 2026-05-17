@extends('admin.layouts.master')

@section('title', 'تفاصيل موافقة التاجر')
@section('page-title', 'تفاصيل طلب موافقة التاجر')

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.order-merchant-approvals.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
</div>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-info-circle"></i>
                تفاصيل طلب الموافقة
            </h5>
        </div>
        
        <div class="p-6">
            <div class="space-y-4">
                <!-- Order Info -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">الطلب</span>
                    <a href="{{ route('admin.orders.show', $item->order_id) }}" class="text-primary-600 hover:text-primary-700 font-semibold">
                        #{{ $item->order_id }}
                    </a>
                </div>
                
                <!-- Merchant Store -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">المحل/التاجر</span>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                            <i class="fas fa-store text-emerald-500 text-sm"></i>
                        </div>
                        <span class="text-secondary-800 dark:text-white">{{ optional($item->merchantStore)->store_name ?? '-' }}</span>
                    </div>
                </div>
                
                <!-- Status -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">الحالة</span>
                    <div>
                        @php
                            $statusClasses = [
                                'بانتظار' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                'موافق' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                'مرفوض' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm {{ $statusClasses[$item->status] ?? 'bg-secondary-100' }}">
                            @if($item->status == 'بانتظار')
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> بانتظار
                            @elseif($item->status == 'موافق')
                                <i class="fas fa-check-circle text-xs"></i> موافق
                            @else
                                <i class="fas fa-times-circle text-xs"></i> مرفوض
                            @endif
                        </span>
                    </div>
                </div>
                
                <!-- Approved By -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">موافق بواسطة</span>
                    <span class="text-secondary-800 dark:text-white">{{ optional($item->approvedBy)->full_name ?? '-' }}</span>
                </div>
                
                <!-- Approved At -->
                <div class="flex items-center justify-between py-3">
                    <span class="text-secondary-500 font-medium">تاريخ الموافقة</span>
                    <span class="text-secondary-800 dark:text-white">{{ optional($item->approved_at)->format('Y-m-d H:i') ?? '-' }}</span>
                </div>
            </div>
            
            <!-- Actions -->
            @if($item->status == 'بانتظار')
            <div class="flex flex-wrap gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <form method="POST" action="{{ route('admin.order-merchant-approvals.approve', $item->id) }}" class="inline">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        موافقة
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.order-merchant-approvals.reject', $item->id) }}" class="inline">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 bg-rose-500 hover:bg-rose-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-times-circle"></i>
                        رفض
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection