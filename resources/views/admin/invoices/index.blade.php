@extends('admin.layouts.master')

@section('title', 'إدارة الفواتير')
@section('page-title', 'الفواتير')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <div class="relative">
        <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 border border-primary-500 text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-xl transition-all duration-300" id="exportDropdownBtn">
            <i class="fas fa-download"></i>
            <i class="fas fa-chevron-down text-xs"></i>
        </button>
        <div class="absolute left-0 mt-2 w-64 bg-white dark:bg-secondary-800 rounded-xl shadow-xl border border-secondary-200 dark:border-secondary-700 z-50 hidden" id="exportDropdownMenu">
            <div class="p-3 border-b border-secondary-200 dark:border-secondary-700">
                <h6 class="font-semibold text-secondary-700 dark:text-secondary-300">تصدير التقارير</h6>
            </div>
            <div class="p-2">
                <button onclick="exportInvoices('excel')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-excel text-emerald-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">تصدير Excel</span>
                        <small class="text-secondary-400 text-xs">تقرير مفصّل</small>
                    </div>
                </button>
                <button onclick="exportInvoices('pdf')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-rose-50 dark:bg-rose-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-pdf text-rose-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">تصدير PDF</span>
                        <small class="text-secondary-400 text-xs">جاهز للطباعة</small>
                    </div>
                </button>
            </div>
        </div>
    </div>
    <a href="{{ route('admin.invoices.statistics') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-purple-500 hover:bg-purple-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-chart-bar"></i>
        <span class="hidden sm:inline">إحصائيات</span>
    </a>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-500 to-indigo-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي الفواتير</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-file-invoice text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">بانتظار الدفع</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['pending']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-sky-500 to-sky-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">مرسلة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['sent']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-paper-plane text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">مدفوعة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['paid']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-purple-500 to-purple-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي المبالغ</p>
                    <p class="text-xl font-bold text-white">{{ number_format($stats['total_amount'] ?? 0, 0) }}</p>
                    <p class="text-xs text-white/50">ريال</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-money-bill text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-teal-500 to-teal-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">المدفوع</p>
                    <p class="text-xl font-bold text-white">{{ number_format($stats['paid_amount'] ?? 0, 0) }}</p>
                    <p class="text-xs text-white/50">ريال</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-hand-holding-usd text-white text-lg"></i>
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
                <h5 class="font-bold text-secondary-800 dark:text-white">فلترة الفواتير</h5>
                <small class="text-secondary-500">{{ $invoices->total() }} فاتورة متاحة</small>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 bg-primary-500 text-white text-sm rounded-full">{{ $invoices->total() }}</span>
            <i class="fas fa-chevron-up text-secondary-500"></i>
        </div>
    </div>
    
    <div class="collapse show p-4 border-t border-secondary-200 dark:border-secondary-700" id="filterCollapse">
        <form method="GET" action="{{ route('admin.invoices.index') }}" id="filterForm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">حالة الفاتورة</label>
                    <select name="invoice_status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        <option value="بانتظار" {{ request('invoice_status') == 'بانتظار' ? 'selected' : '' }}>بانتظار الدفع</option>
                        <option value="مرسلة" {{ request('invoice_status') == 'مرسلة' ? 'selected' : '' }}>مرسلة</option>
                        <option value="مدفوعة" {{ request('invoice_status') == 'مدفوعة' ? 'selected' : '' }}>مدفوعة</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">نوع الفاتورة</label>
                    <select name="invoice_type" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        <option value="merchant" {{ request('invoice_type') == 'merchant' ? 'selected' : '' }}>فاتورة تاجر</option>
                        <option value="master" {{ request('invoice_type') == 'master' ? 'selected' : '' }}>فاتورة رئيسية</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">التاجر</label>
                    <select name="merchant_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        @foreach($merchants as $merchant)
                            <option value="{{ $merchant->id }}" {{ request('merchant_id') == $merchant->id ? 'selected' : '' }}>{{ $merchant->store_name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">العميل</label>
                    <select name="customer_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->store_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">رقم الطلب</label>
                    <input type="text" name="order_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" placeholder="رقم الطلب" value="{{ request('order_id') }}">
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">من تاريخ</label>
                    <input type="date" name="date_from" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" value="{{ request('date_from') }}">
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">إلى تاريخ</label>
                    <input type="date" name="date_to" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" value="{{ request('date_to') }}">
                </div>
            </div>
            
            <div class="flex gap-2 mt-4">
                <button type="submit" class="px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center gap-2">
                    <i class="fas fa-search"></i> بحث
                </button>
                <a href="{{ route('admin.invoices.index') }}" class="px-5 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-lg hover:bg-secondary-300 transition-all">
                    <i class="fas fa-redo-alt"></i> إعادة تعيين
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Invoices Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[1000px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الفاتورة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الطلب</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">النوع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">التاجر</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">العميل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">المدفوع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">المتبقي</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">التاريخ</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3">
                        <span class="font-semibold text-primary-600">#{{ $invoice->id }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.orders.show', $invoice->order_id) }}" class="text-primary-600 hover:text-primary-700">
                            #{{ $invoice->order_id }}
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        @if($invoice->invoice_type == 'master')
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-purple-100 text-purple-700">
                                <i class="fas fa-star"></i> رئيسية
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-sky-100 text-sky-700">
                                <i class="fas fa-tag"></i> تاجر
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        @if($invoice->merchant)
                            <a href="{{ route('admin.stores.show', $invoice->merchant->id) }}" class="text-secondary-700 hover:text-primary-600">
                                {{ $invoice->merchant->store_name }}
                            </a>
                        @else
                            <span class="text-secondary-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        @if($invoice->customer)
                            <a href="{{ route('admin.stores.show', $invoice->customer->id) }}" class="text-secondary-700 hover:text-primary-600">
                                {{ $invoice->customer->store_name }}
                            </a>
                        @else
                            <span class="text-secondary-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-semibold text-secondary-800">{{ number_format($invoice->total_amount, 2) }} ريال</span></td>
                    <td class="px-4 py-3 hidden md:table-cell text-emerald-600">{{ number_format($invoice->paid_amount, 2) }} ريال</span></td>
                    <td class="px-4 py-3 hidden lg:table-cell text-rose-600">{{ number_format($invoice->remaining_amount, 2) }} ريال</span></td>
                    <td class="px-4 py-3">
                        @php
                            $invoiceStatusClasses = [
                                'بانتظار' => 'bg-amber-100 text-amber-700',
                                'مرسلة' => 'bg-sky-100 text-sky-700',
                                'مدفوعة' => 'bg-emerald-100 text-emerald-700',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $invoiceStatusClasses[$invoice->invoice_status] ?? 'bg-secondary-100' }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                            {{ $invoice->invoice_status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-secondary-500 text-sm">{{ $invoice->created_at->format('Y-m-d') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.invoices.show', $invoice->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white flex items-center justify-center transition-all" title="عرض">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            @if($invoice->invoice_status != 'مدفوعة')
                                <button onclick="markAsPaid({{ $invoice->id }})" class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all" title="تحديد كمدفوعة">
                                    <i class="fas fa-check-circle text-sm"></i>
                                </button>
                            @endif
                            <a href="{{ route('admin.invoices.download', $invoice->id) }}" class="w-8 h-8 rounded-lg bg-secondary-100 dark:bg-secondary-700 text-secondary-600 hover:bg-secondary-500 hover:text-white transition-all" title="تحميل PDF" target="_blank">
                                <i class="fas fa-download text-sm"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="px-4 py-12 text-center">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-file-invoice text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد فواتير</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يتم العثور على أي فواتير مطابقة لمعايير البحث</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($invoices->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            عرض {{ $invoices->firstItem() }} - {{ $invoices->lastItem() }} من {{ $invoices->total() }} فاتورة
        </div>
        <div>
            {{ $invoices->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

<!-- Mark as Paid Form -->
<form id="mark-paid-form" method="POST" class="hidden">
    @csrf
</form>

<script>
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
});

function markAsPaid(invoiceId) {
    confirmDialog('تأكيد الدفع', 'هل أنت متأكد من تحديد هذه الفاتورة كمدفوعة؟').then((result) => {
        if (result.isConfirmed) {
            $('#mark-paid-form').attr('action', '{{ url("admin/invoices") }}/' + invoiceId + '/mark-paid');
            $('#mark-paid-form').submit();
        }
    });
}

function exportInvoices(format) {
    const params = $('#filterForm').serialize();
    window.location.href = '{{ route("admin.invoices.export") }}?format=' + format + '&' + params;
}
</script>
@endsection