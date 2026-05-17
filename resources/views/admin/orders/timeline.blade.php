@extends('admin.layouts.master')

@section('title', 'الجدول الزمني للطلب')
@section('page-title', 'الجدول الزمني للطلب #' . $order->id)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-eye"></i>
        العودة للطلب
    </a>
</div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-history"></i>
                تسلسل الأحداث
            </h5>
            <p class="text-white/80 text-sm mt-1">الجدول الزمني لتطور حالة الطلب</p>
        </div>
        
        <div class="p-6">
            <div class="relative pr-8">
                <!-- Timeline line -->
                <div class="absolute right-3 top-0 bottom-0 w-0.5 bg-secondary-200 dark:bg-secondary-700"></div>
                
                <div class="space-y-6">
                    @foreach($timeline as $event)
                    <div class="relative group">
                        <!-- Timeline dot -->
                        <div class="absolute -right-8 top-1/2 -translate-y-1/2">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center shadow-lg transition-transform group-hover:scale-110" 
                                 style="background-color: {{ $event['color'] == 'primary' ? '#6366f1' : ($event['color'] == 'success' ? '#10b981' : ($event['color'] == 'warning' ? '#f59e0b' : ($event['color'] == 'danger' ? '#ef4444' : '#64748b'))) }}">
                                <i class="fas {{ $event['icon'] }} text-white text-sm"></i>
                            </div>
                        </div>
                        
                        <!-- Timeline content -->
                        <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-5 mr-8 hover:shadow-md transition-shadow">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="text-base font-bold text-secondary-800 dark:text-white">{{ $event['event'] }}</span>
                                </div>
                                <div class="flex items-center gap-3 text-xs text-secondary-500">
                                    <span><i class="fas fa-calendar-alt ml-1"></i> {{ $event['date']->format('Y-m-d') }}</span>
                                    <span><i class="fas fa-clock ml-1"></i> {{ $event['date']->format('H:i') }}</span>
                                </div>
                            </div>
                            @if(isset($event['details']))
                            <p class="text-sm text-secondary-600 dark:text-secondary-400">{{ $event['details'] }}</p>
                            @endif
                            @if(isset($event['user']))
                            <div class="mt-3 pt-2 border-t border-secondary-200 dark:border-secondary-700">
                                <p class="text-xs text-secondary-500">
                                    <i class="fas fa-user ml-1"></i>
                                    بواسطة: {{ $event['user'] }}
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                    
                    <!-- Current status marker -->
                    <div class="relative">
                        <div class="absolute -right-8 top-1/2 -translate-y-1/2">
                            <div class="w-8 h-8 rounded-full bg-primary-500 flex items-center justify-center shadow-lg animate-pulse">
                                <i class="fas fa-flag-checkered text-white text-sm"></i>
                            </div>
                        </div>
                        <div class="bg-primary-50 dark:bg-primary-900/20 rounded-xl p-5 mr-8 border-r-4 border-primary-500">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-base font-bold text-primary-700 dark:text-primary-400">الوضع الحالي للطلب</span>
                                <span class="inline-flex items-center gap-2 px-3 py-1 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full text-sm">
                                    <span class="w-2 h-2 rounded-full bg-primary-500 animate-pulse"></span>
                                    {{ $order->status }}
                                </span>
                            </div>
                            <p class="text-sm text-secondary-600 dark:text-secondary-400 mt-2">
                                آخر تحديث: {{ $order->updated_at->format('Y-m-d H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Summary Card -->
        <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 bg-secondary-50 dark:bg-secondary-700/30">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="text-center">
                    <p class="text-xs text-secondary-500">رقم الطلب</p>
                    <p class="text-lg font-bold text-primary-600">#{{ $order->id }}</p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-secondary-500">تاريخ الإنشاء</p>
                    <p class="text-sm font-semibold text-secondary-800">{{ $order->created_at->format('Y-m-d') }}</p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-secondary-500">إجمالي الطلب</p>
                    <p class="text-sm font-semibold text-secondary-800">{{ number_format($order->total_amount + $order->delivery_fee, 2) }} ريال</p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-secondary-500">عدد المنتجات</p>
                    <p class="text-sm font-semibold text-secondary-800">{{ $order->orderDetails->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection