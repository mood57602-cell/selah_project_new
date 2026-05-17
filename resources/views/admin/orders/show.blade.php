@extends('admin.layouts.master')

@section('title', 'تفاصيل الطلب')
@section('page-title', 'تفاصيل الطلب #' . $order->id)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
    <a href="{{ route('admin.orders.timeline', $order->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-history"></i>
        الجدول الزمني
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Customer Info -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-info-500 to-info-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-user"></i>
                    معلومات العميل
                </h5>
            </div>
            <div class="p-5">
                @if($order->grocery)
                    <div class="space-y-3">
                        <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                            <span class="text-secondary-500 text-sm">اسم المحل</span>
                            <a href="{{ route('admin.stores.show', $order->grocery->id) }}" class="text-primary-600 font-semibold text-sm">
                                {{ $order->grocery->store_name }}
                            </a>
                        </div>
                        <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                            <span class="text-secondary-500 text-sm">المالك</span>
                            <span class="text-secondary-800 dark:text-white text-sm">{{ $order->grocery->owner->full_name ?? '—' }}</span>
                        </div>
                        <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                            <span class="text-secondary-500 text-sm">رقم الهاتف</span>
                            <a href="tel:{{ $order->grocery->owner->phone ?? '' }}" class="text-primary-600 text-sm">
                                {{ $order->grocery->owner->phone ?? '—' }}
                            </a>
                        </div>
                        @if($order->grocery->owner->email)
                        <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                            <span class="text-secondary-500 text-sm">البريد الإلكتروني</span>
                            <a href="mailto:{{ $order->grocery->owner->email }}" class="text-primary-600 text-sm">
                                {{ $order->grocery->owner->email }}
                            </a>
                        </div>
                        @endif
                        <div class="flex justify-between items-center">
                            <span class="text-secondary-500 text-sm">عنوان التوصيل</span>
                            <span class="text-secondary-800 dark:text-white text-sm text-left">{{ $order->delivery_address }}</span>
                        </div>
                    </div>
                @else
                    <p class="text-secondary-500 text-sm">لا توجد معلومات للعميل</p>
                @endif
            </div>
        </div>
        
        <!-- Order Info -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-shopping-cart"></i>
                    معلومات الطلب
                </h5>
            </div>
            <div class="p-5 space-y-3">
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                    <span class="text-secondary-500 text-sm">حالة الطلب</span>
                    @php
                        $statusColors = [
                            'قيد_الانتظار' => 'bg-amber-100 text-amber-700',
                            'قيد_المعالجة' => 'bg-sky-100 text-sky-700',
                            'مكتمل' => 'bg-emerald-100 text-emerald-700',
                            'ملغي' => 'bg-rose-100 text-rose-700',
                            'مرفوض' => 'bg-rose-100 text-rose-700'
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs {{ $statusColors[$order->status] ?? 'bg-secondary-100' }}">
                        {{ $order->status }}
                    </span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                    <span class="text-secondary-500 text-sm">طريقة الدفع</span>
                    <span class="text-secondary-800 dark:text-white">{{ $order->paymentMethod->name ?? '—' }}</span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                    <span class="text-secondary-500 text-sm">حالة الدفع</span>
                    @php
                        $paymentColors = [
                            'بانتظار_الدفع' => 'bg-amber-100 text-amber-700',
                            'مدفوع' => 'bg-emerald-100 text-emerald-700',
                            'فشل_الدفع' => 'bg-rose-100 text-rose-700'
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs {{ $paymentColors[$order->payment_status] ?? 'bg-secondary-100' }}">
                        {{ $order->payment_status == 'بانتظار_الدفع' ? 'بانتظار الدفع' : ($order->payment_status == 'مدفوع' ? 'مدفوع' : 'فشل الدفع') }}
                    </span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                    <span class="text-secondary-500 text-sm">تدفق الموافقة</span>
                    <span class="px-2 py-1 rounded-full text-xs {{ $order->approval_flow == 'support' ? 'bg-sky-100 text-sky-700' : 'bg-primary-100 text-primary-700' }}">
                        {{ $order->approval_flow == 'support' ? 'دعم فني' : 'تاجر' }}
                    </span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                    <span class="text-secondary-500 text-sm">إجمالي المنتجات</span>
                    <span class="text-secondary-800 dark:text-white">{{ number_format($order->total_amount, 2) }} ريال</span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                    <span class="text-secondary-500 text-sm">رسوم التوصيل</span>
                    <span class="text-secondary-800 dark:text-white">{{ number_format($order->delivery_fee, 2) }} ريال</span>
                </div>
                <div class="flex justify-between items-center pt-2">
                    <span class="text-secondary-500 font-bold">الإجمالي الكلي</span>
                    <span class="text-primary-600 font-bold text-lg">{{ number_format($order->total_amount + $order->delivery_fee, 2) }} ريال</span>
                </div>
            </div>
        </div>
        
        <!-- Delivery Info -->
        @if($order->delivery)
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-truck"></i>
                    معلومات التوصيل
                </h5>
            </div>
            <div class="p-5 space-y-3">
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                    <span class="text-secondary-500 text-sm">حالة التوصيل</span>
                    @php
                        $deliveryColors = [
                            'بانتظار' => 'bg-amber-100 text-amber-700',
                            'تم_الاستلام' => 'bg-sky-100 text-sky-700',
                            'في_الطريق' => 'bg-blue-100 text-blue-700',
                            'تم_التسليم' => 'bg-emerald-100 text-emerald-700'
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs {{ $deliveryColors[$order->delivery->status] ?? 'bg-secondary-100' }}">
                        {{ $order->delivery->status }}
                    </span>
                </div>
                @if($order->delivery->deliveryMan)
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                    <span class="text-secondary-500 text-sm">مندوب التوصيل</span>
                    <a href="{{ route('admin.users.show', $order->delivery->deliveryMan->id) }}" class="text-primary-600 text-sm">
                        {{ $order->delivery->deliveryMan->full_name }}
                    </a>
                </div>
                @endif
                @if($order->delivery->delivery_man_phone)
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                    <span class="text-secondary-500 text-sm">رقم المندوب</span>
                    <a href="tel:{{ $order->delivery->delivery_man_phone }}" class="text-primary-600 text-sm" dir="ltr">
                        {{ $order->delivery->delivery_man_phone }}
                    </a>
                </div>
                @endif
                @if($order->delivery->picked_up_at)
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100">
                    <span class="text-secondary-500 text-sm">تاريخ الاستلام</span>
                    <span class="text-secondary-600 text-sm">{{ $order->delivery->picked_up_at->format('Y-m-d H:i') }}</span>
                </div>
                @endif
                @if($order->delivery->delivered_at)
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500 text-sm">تاريخ التسليم</span>
                    <span class="text-secondary-600 text-sm">{{ $order->delivery->delivered_at->format('Y-m-d H:i') }}</span>
                </div>
                @endif
            </div>
            <div class="p-4 border-t border-secondary-100">
                <a href="{{ route('admin.deliveries.track', $order->delivery->id) }}" class="block w-full text-center px-4 py-2 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all">
                    <i class="fas fa-map-marked-alt ml-2"></i>
                    تتبع التوصيل
                </a>
            </div>
        </div>
        @endif
    </div>
    
    <!-- Right Column -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Products Table -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-box"></i>
                    المنتجات المطلوبة
                </h5>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px]">
                    <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr class="text-right">
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المنتج</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المحل</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الكمية</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">السعر</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderDetails as $detail)
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.products.show', $detail->product_id) }}" class="text-primary-600 hover:text-primary-700">
                                    {{ $detail->product->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.stores.show', $detail->store_id) }}" class="text-secondary-700 hover:text-primary-600">
                                    {{ $detail->store->store_name }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-secondary-800">{{ $detail->quantity }}</td>
                            <td class="px-4 py-3 text-secondary-600">{{ number_format($detail->price_at_time, 2) }} ريال</td>
                            <td class="px-4 py-3 font-semibold text-primary-600">{{ number_format($detail->subtotal, 2) }} ريال</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr>
                            <th colspan="4" class="px-4 py-3 text-left text-sm text-secondary-600">إجمالي المنتجات</th>
                            <td class="px-4 py-3 font-bold text-secondary-800">{{ number_format($order->total_amount, 2) }} ريال</td>
                        </tr>
                        <tr>
                            <th colspan="4" class="px-4 py-3 text-left text-sm text-secondary-600">رسوم التوصيل</th>
                            <td class="px-4 py-3 font-bold text-secondary-800">{{ number_format($order->delivery_fee, 2) }} ريال</td>
                        </tr>
                        <tr class="bg-primary-50 dark:bg-primary-900/20">
                            <th colspan="4" class="px-4 py-3 text-left text-sm font-bold text-primary-700">الإجمالي الكلي</th>
                            <td class="px-4 py-3 font-bold text-primary-700 text-lg">{{ number_format($order->total_amount + $order->delivery_fee, 2) }} ريال</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <!-- Order Actions -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-cog"></i>
                    إجراءات الطلب
                </h5>
            </div>
            <div class="p-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Update Status -->
                    <div>
                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="block text-sm text-secondary-600 mb-2">تحديث حالة الطلب</label>
                                <select name="status" class="w-full px-4 py-2 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500">
                                    <option value="قيد_الانتظار" {{ $order->status == 'قيد_الانتظار' ? 'selected' : '' }}>قيد الانتظار</option>
                                    <option value="قيد_المعالجة" {{ $order->status == 'قيد_المعالجة' ? 'selected' : '' }}>قيد المعالجة</option>
                                    <option value="مكتمل" {{ $order->status == 'مكتمل' ? 'selected' : '' }}>مكتمل</option>
                                    <option value="ملغي" {{ $order->status == 'ملغي' ? 'selected' : '' }}>ملغي</option>
                                    <option value="مرفوض" {{ $order->status == 'مرفوض' ? 'selected' : '' }}>مرفوض</option>
                                </select>
                            </div>
                            <div class="mb-3 hidden" id="cancellationReasonGroup">
                                <label class="block text-sm text-secondary-600 mb-2">سبب الإلغاء/الرفض</label>
                                <textarea name="cancellation_reason" class="w-full px-4 py-2 border border-secondary-300 rounded-xl" rows="2"></textarea>
                            </div>
                            <button type="submit" class="w-full px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl transition-all">
                                <i class="fas fa-sync ml-2"></i> تحديث الحالة
                            </button>
                        </form>
                    </div>
                    
                    <!-- Set Delivery Fee -->
                    <div>
                        <form action="{{ route('admin.orders.set-fee', $order->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="block text-sm text-secondary-600 mb-2">رسوم التوصيل</label>
                                <div class="flex">
                                    <input type="number" step="0.01" name="delivery_fee" class="flex-1 px-4 py-2 border border-secondary-300 rounded-r-xl focus:ring-2 focus:ring-primary-500" value="{{ $order->delivery_fee }}" required>
                                    <span class="px-3 py-2 bg-secondary-100 border border-secondary-300 border-r-0 rounded-l-xl text-secondary-600">ريال</span>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" onclick="calculateDeliveryFee({{ $order->id }})" class="flex-1 px-4 py-2 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all">
                                    <i class="fas fa-calculator ml-2"></i> حساب تلقائي
                                </button>
                                <button type="submit" class="flex-1 px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl transition-all">
                                    <i class="fas fa-check ml-2"></i> تحديد
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <hr class="my-4 border-secondary-200 dark:border-secondary-700">
                
                <!-- Additional Actions -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <a href="{{ route('admin.invoices.create-for-order', $order->id) }}" class="flex items-center justify-center gap-2 px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all">
                        <i class="fas fa-file-invoice"></i>
                        إنشاء فاتورة
                    </a>
                    <a href="{{ route('admin.orders.timeline', $order->id) }}" class="flex items-center justify-center gap-2 px-4 py-2 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all">
                        <i class="fas fa-history"></i>
                        الجدول الزمني
                    </a>
                    @if($order->status == 'قيد_الانتظار' && $order->approval_flow == 'support')
                        <button onclick="splitOrder({{ $order->id }})" class="flex items-center justify-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl transition-all">
                            <i class="fas fa-cut"></i>
                            تفكيك الطلب
                        </button>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Split Modal -->
        <div id="splitModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
            <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
                <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between sticky top-0 bg-white dark:bg-secondary-800">
                    <h5 class="font-bold text-secondary-800 dark:text-white">تفكيك الطلب - معاينة التجار</h5>
                    <button onclick="closeSplitModal()" class="text-secondary-400 hover:text-secondary-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form id="splitConfirmForm" method="POST" action="{{ url('admin/orders') }}/{{ $order->id }}/split">
                    @csrf
                    <div class="p-4">
                        <p class="text-secondary-600 mb-4">راجع إجمالي كل تاجر واضبط رسوم التوصيل لكل طلب تاجر قبل التفكيك.</p>
                        @foreach($merchantProducts as $storeId => $items)
                            @php $store = $items->first()->store; $subtotal = $items->sum('subtotal'); @endphp
                            <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-4 mb-3">
                                <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                                    <strong class="text-secondary-800 dark:text-white">{{ $store->store_name ?? 'محل' }} (ID: {{ $store->id ?? $storeId }})</strong>
                                    <span>إجمالي المنتجات: {{ number_format($subtotal,2) }} ريال</span>
                                </div>
                                <div>
                                    <label class="text-sm text-secondary-600">رسوم التوصيل للطلب</label>
                                    <input type="number" step="0.01" name="merchant_fees[{{ $store->id ?? $storeId }}]" class="w-full px-4 py-2 border border-secondary-300 rounded-xl mt-1" value="0">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex justify-end gap-3 sticky bottom-0 bg-white dark:bg-secondary-800">
                        <button type="button" onclick="closeSplitModal()" class="px-4 py-2 bg-secondary-200 rounded-lg">إلغاء</button>
                        <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg">تأكيد التفكيك</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Update cancellation reason visibility
$('select[name="status"]').on('change', function() {
    if ($(this).val() == 'ملغي' || $(this).val() == 'مرفوض') {
        $('#cancellationReasonGroup').removeClass('hidden');
    } else {
        $('#cancellationReasonGroup').addClass('hidden');
    }
}).trigger('change');

function calculateDeliveryFee(orderId) {
    $.get('{{ route("admin.orders.calculate-fee", $order->id) }}', function(data) {
        if (data.success) {
            $('input[name="delivery_fee"]').val(data.fee);
            Swal.fire({ title: 'تم الحساب', text: 'رسوم التوصيل: ' + data.fee + ' ريال', icon: 'success', timer: 2000, showConfirmButton: false });
        } else {
            Swal.fire({ title: 'خطأ', text: data.message, icon: 'error' });
        }
    }).fail(function() {
        Swal.fire({ title: 'خطأ', text: 'حدث خطأ في حساب رسوم التوصيل', icon: 'error' });
    });
}

function splitOrder(orderId) {
    $('#splitModal').removeClass('hidden');
}

function closeSplitModal() {
    $('#splitModal').addClass('hidden');
}

$('#splitModal').on('click', function(e) {
    if (e.target === this) closeSplitModal();
});
</script>
@endsection