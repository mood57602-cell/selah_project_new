@extends('admin.layouts.master')

@section('title', 'تفاصيل طريقة الدفع')
@section('page-title', 'تفاصيل طريقة الدفع: ' . $method->name)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.payment-methods.edit', $method->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-edit"></i>
        تعديل
    </a>
    <a href="{{ route('admin.payment-methods.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column - Method Info -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Basic Info Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-info-circle"></i>
                    معلومات طريقة الدفع
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">الاسم</span>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                            <i class="fas fa-credit-card text-primary-500"></i>
                        </div>
                        <span class="font-semibold text-secondary-800 dark:text-white">{{ $method->name }}</span>
                    </div>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">الحالة</span>
                    @if($method->is_active)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> نشط
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span> غير نشط
                        </span>
                    @endif
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">تاريخ الإنشاء</span>
                    <span class="text-secondary-600">{{ $method->created_at->format('Y-m-d H:i') }}</span>
                </div>
                
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">آخر تحديث</span>
                    <span class="text-secondary-600">{{ $method->updated_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Statistics Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-pie"></i>
                    إحصائيات
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-blue-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">إجمالي الطلبات</p>
                        <p class="text-2xl font-bold text-secondary-800 dark:text-white">{{ number_format($stats['total_orders']) }}</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-exchange-alt text-purple-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">إجمالي المعاملات</p>
                        <p class="text-2xl font-bold text-secondary-800 dark:text-white">{{ number_format($stats['total_transactions']) }}</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-money-bill-wave text-emerald-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">إجمالي المبالغ</p>
                        <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($stats['total_amount'], 2) }} <span class="text-sm">ريال</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Recent Orders -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-blue-500 to-blue-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-clock"></i>
                    آخر الطلبات باستخدام هذه الطريقة
                </h5>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px]">
                    <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr class="text-right">
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الطلب</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">العميل</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">حالة الدفع</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">التاريخ</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($method->orders()->with('grocery')->latest()->take(10)->get() as $order)
                        <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                            <td class="px-4 py-3">
                                <span class="font-semibold text-primary-600">#{{ $order->id }}</span>
                            </td>
                            <td class="px-4 py-3 text-secondary-800 dark:text-white">{{ $order->grocery->store_name ?? '—' }}</span></td>
                            <td class="px-4 py-3 text-secondary-600">{{ number_format($order->total_amount + $order->delivery_fee, 2) }} ريال</span></td>
                            <td class="px-4 py-3">
                                @if($order->payment_status == 'مدفوع')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700">مدفوع</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-amber-100 text-amber-700">بانتظار الدفع</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 hidden md:table-cell text-secondary-500 text-sm">{{ $order->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-info-600 hover:text-info-700">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-secondary-500">
                                <i class="fas fa-shopping-cart fa-3x opacity-30 mb-3 block"></i>
                                لا توجد طلبات
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Recent Transactions -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-purple-500 to-purple-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-list"></i>
                    آخر المعاملات المالية
                </h5>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px]">
                    <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr class="text-right">
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الفاتورة</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">التاريخ</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($method->transactions()->with('invoice')->latest()->take(10)->get() as $transaction)
                        <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                            <td class="px-4 py-3 text-secondary-600">{{ $transaction->id }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.invoices.show', $transaction->invoice_id) }}" class="text-primary-600 hover:text-primary-700">
                                    #{{ $transaction->invoice_id }}
                                </a>
                            </td>
                            <td class="px-4 py-3 font-semibold text-secondary-800">{{ number_format($transaction->amount, 2) }} ريال</span></td>
                            <td class="px-4 py-3">
                                @if($transaction->status == 'ناجحة')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700">ناجحة</span>
                                @elseif($transaction->status == 'فشلت')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-rose-100 text-rose-700">فشلت</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-amber-100 text-amber-700">قيد الانتظار</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 hidden md:table-cell text-secondary-500 text-sm">{{ $transaction->transaction_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.invoices.show', $transaction->invoice_id) }}" class="text-info-600 hover:text-info-700">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-secondary-500">
                                <i class="fas fa-exchange-alt fa-3x opacity-30 mb-3 block"></i>
                                لا توجد معاملات
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection