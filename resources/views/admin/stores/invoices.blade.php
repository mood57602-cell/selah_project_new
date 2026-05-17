@extends('admin.layouts.master')

@section('title', 'فواتير المتجر')
@section('page-title', 'فواتير: ' . $store->store_name)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.stores.show', $store->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للمتجر
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Sent Invoices -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-paper-plane"></i>
                فواتير صادرة (كـ تاجر)
            </h5>
            <p class="text-white/80 text-sm mt-1">الفواتير التي أرسلها هذا المتجر للتجار الآخرين</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px]">
                <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                    <tr class="text-right">
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الفاتورة</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">العميل</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">التاريخ</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sentInvoices as $invoice)
                    <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                        <td class="px-4 py-3">
                            <span class="font-semibold text-primary-600">#{{ $invoice->id }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.stores.show', $invoice->customer_id) }}" class="text-primary-600 hover:text-primary-700">
                                {{ $invoice->customer->store_name ?? '—' }}
                            </a>
                        </td>
                        <td class="px-4 py-3">{{ number_format($invoice->total_amount, 2) }} ريال</span></td>
                        <td class="px-4 py-3">
                            @php
                                $invoiceStatusColors = [
                                    'بانتظار' => 'bg-amber-100 text-amber-700',
                                    'مرسلة' => 'bg-sky-100 text-sky-700',
                                    'مدفوعة' => 'bg-emerald-100 text-emerald-700',
                                ];
                            @endphp
                            <span class="inline-flex px-2 py-1 rounded-full text-xs {{ $invoiceStatusColors[$invoice->invoice_status] ?? 'bg-secondary-100' }}">
                                {{ $invoice->invoice_status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-secondary-500 text-sm">{{ $invoice->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.invoices.show', $invoice->id) }}" class="text-info-600 hover:text-info-700">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-secondary-500">
                            <i class="fas fa-file-invoice fa-3x opacity-30 mb-3 block"></i>
                            لا توجد فواتير صادرة
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sentInvoices->hasPages())
        <div class="p-4 border-t border-secondary-200 dark:border-secondary-700">
            {{ $sentInvoices->links() }}
        </div>
        @endif
    </div>
    
    <!-- Received Invoices -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-inbox"></i>
                فواتير واردة (كـ عميل)
            </h5>
            <p class="text-white/80 text-sm mt-1">الفواتير التي استلمها هذا المتجر من التجار</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px]">
                <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                    <tr class="text-right">
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الفاتورة</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">التاجر</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">التاريخ</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($receivedInvoices as $invoice)
                    <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                        <td class="px-4 py-3">
                            <span class="font-semibold text-primary-600">#{{ $invoice->id }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.stores.show', $invoice->store_id) }}" class="text-primary-600 hover:text-primary-700">
                                {{ $invoice->merchant->store_name ?? '—' }}
                            </a>
                        </td>
                        <td class="px-4 py-3">{{ number_format($invoice->total_amount, 2) }} ريال</span></td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-1 rounded-full text-xs {{ $invoiceStatusColors[$invoice->invoice_status] ?? 'bg-secondary-100' }}">
                                {{ $invoice->invoice_status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-secondary-500 text-sm">{{ $invoice->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.invoices.show', $invoice->id) }}" class="text-info-600 hover:text-info-700">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-secondary-500">
                            <i class="fas fa-file-invoice fa-3x opacity-30 mb-3 block"></i>
                            لا توجد فواتير واردة
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($receivedInvoices->hasPages())
        <div class="p-4 border-t border-secondary-200 dark:border-secondary-700">
            {{ $receivedInvoices->links() }}
        </div>
        @endif
    </div>
</div>
@endsection