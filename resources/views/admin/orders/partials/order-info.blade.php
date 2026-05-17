@php
    $statusColors = [
        'قيد_الانتظار' => 'warning',
        'قيد_المعالجة' => 'info',
        'مكتمل' => 'success',
        'ملغي' => 'danger',
        'مرفوض' => 'danger',
    ];
    
    $paymentStatusColors = [
        'بانتظار_الدفع' => 'warning',
        'مدفوع' => 'success',
        'فشل_الدفع' => 'danger',
    ];
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
    <div class="bg-{{ $statusColors[$order->status] ?? 'secondary' }}-50 dark:bg-{{ $statusColors[$order->status] ?? 'secondary' }}-900/20 rounded-xl p-3 flex items-center gap-3">
        <div class="w-10 h-10 bg-{{ $statusColors[$order->status] ?? 'secondary' }}-500 rounded-lg flex items-center justify-center">
            <i class="fas fa-shopping-cart text-white"></i>
        </div>
        <div>
            <p class="text-xs text-secondary-500">حالة الطلب</p>
            <p class="font-semibold text-secondary-800 dark:text-white">
                @switch($order->status)
                    @case('قيد_الانتظار') قيد الانتظار @break
                    @case('قيد_المعالجة') قيد المعالجة @break
                    @case('مكتمل') مكتمل @break
                    @case('ملغي') ملغي @break
                    @case('مرفوض') مرفوض @break
                    @default {{ $order->status }}
                @endswitch
            </p>
        </div>
    </div>
    
    <div class="bg-{{ $paymentStatusColors[$order->payment_status] ?? 'secondary' }}-50 dark:bg-{{ $paymentStatusColors[$order->payment_status] ?? 'secondary' }}-900/20 rounded-xl p-3 flex items-center gap-3">
        <div class="w-10 h-10 bg-{{ $paymentStatusColors[$order->payment_status] ?? 'secondary' }}-500 rounded-lg flex items-center justify-center">
            <i class="fas fa-credit-card text-white"></i>
        </div>
        <div>
            <p class="text-xs text-secondary-500">حالة الدفع</p>
            <p class="font-semibold text-secondary-800 dark:text-white">
                @switch($order->payment_status)
                    @case('بانتظار_الدفع') بانتظار الدفع @break
                    @case('مدفوع') مدفوع @break
                    @case('فشل_الدفع') فشل الدفع @break
                    @default {{ $order->payment_status }}
                @endswitch
            </p>
        </div>
    </div>
    
    <div class="bg-info-50 dark:bg-info-900/20 rounded-xl p-3 flex items-center gap-3">
        <div class="w-10 h-10 bg-info-500 rounded-lg flex items-center justify-center">
            <i class="fas fa-money-bill text-white"></i>
        </div>
        <div>
            <p class="text-xs text-secondary-500">طريقة الدفع</p>
            <p class="font-semibold text-secondary-800 dark:text-white">{{ $order->paymentMethod->name ?? '—' }}</p>
        </div>
    </div>
    
    <div class="bg-secondary-50 dark:bg-secondary-800 rounded-xl p-3 flex items-center gap-3">
        <div class="w-10 h-10 bg-secondary-500 rounded-lg flex items-center justify-center">
            <i class="fas fa-calendar text-white"></i>
        </div>
        <div>
            <p class="text-xs text-secondary-500">تاريخ الطلب</p>
            <p class="font-semibold text-secondary-800 dark:text-white">{{ $order->created_at->format('Y-m-d H:i') }}</p>
        </div>
    </div>
</div>