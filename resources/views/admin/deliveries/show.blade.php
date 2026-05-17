@extends('admin.layouts.master')

@section('title', 'تفاصيل التوصيلة')
@section('page-title', 'تفاصيل التوصيلة #' . $delivery->id)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Delivery Info -->
    <div class="lg:col-span-1">
        <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-info-500 to-info-600">
                <h5 class="font-bold text-white">معلومات التوصيلة</h5>
            </div>
            <div class="p-4">
                <table class="w-full">
                    <tr class="border-b border-secondary-100 dark:border-secondary-700">
                        <th class="py-3 text-right text-secondary-500 font-medium w-2/5">رقم التوصيلة</th>
                        <td class="py-3 text-secondary-800 dark:text-white">#{{ $delivery->id }}</td>
                    </tr>
                    <tr class="border-b border-secondary-100 dark:border-secondary-700">
                        <th class="py-3 text-right text-secondary-500 font-medium">رقم الطلب</th>
                        <td class="py-3">
                            <a href="{{ route('admin.orders.show', $delivery->order_id) }}" class="text-primary-600 hover:text-primary-700 font-semibold">
                                #{{ $delivery->order_id }}
                            </a>
                        </td>
                    </tr>
                    <tr class="border-b border-secondary-100 dark:border-secondary-700">
                        <th class="py-3 text-right text-secondary-500 font-medium">الحالة</th>
                        <td class="py-3">
                            @php
                                $statusColors = [
                                    'بانتظار' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                    'تم_الاستلام' => 'bg-info-100 text-info-700 dark:bg-info-900/30 dark:text-info-400',
                                    'في_الطريق' => 'bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-400',
                                    'تم_التسليم' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                ];
                                $statusColor = $statusColors[$delivery->status] ?? 'bg-secondary-100 text-secondary-600';
                            @endphp
                            <span class="inline-flex px-2 py-1 rounded-full text-xs {{ $statusColor }}">
                                {{ $delivery->status }}
                            </span>
                        </td>
                    </tr>
                    <tr class="border-b border-secondary-100 dark:border-secondary-700">
                        <th class="py-3 text-right text-secondary-500 font-medium">تاريخ الإنشاء</th>
                        <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                    @if($delivery->picked_up_at)
                    <tr class="border-b border-secondary-100 dark:border-secondary-700">
                        <th class="py-3 text-right text-secondary-500 font-medium">تاريخ الاستلام</th>
                        <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->picked_up_at->format('Y-m-d H:i') }}</td>
                    </tr>
                    @endif
                    @if($delivery->delivered_at)
                    <tr>
                        <th class="py-3 text-right text-secondary-500 font-medium">تاريخ التسليم</th>
                        <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->delivered_at->format('Y-m-d H:i') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
        
        <!-- Delivery Man Info -->
        <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden mt-6">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white">مندوب التوصيل</h5>
            </div>
            <div class="p-4">
                @if($delivery->deliveryMan)
                    <table class="w-full">
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <th class="py-3 text-right text-secondary-500 font-medium w-2/5">الاسم</th>
                            <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->deliveryMan->full_name }}</td>
                        </tr>
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <th class="py-3 text-right text-secondary-500 font-medium">رقم الهاتف</th>
                            <td class="py-3">
                                <a href="tel:{{ $delivery->deliveryMan->phone }}" class="text-primary-600 hover:text-primary-700">
                                    {{ $delivery->deliveryMan->phone }}
                                </a>
                            </td>
                        </tr>
                        @if($delivery->delivery_man_phone)
                        <tr>
                            <th class="py-3 text-right text-secondary-500 font-medium">رقم بديل</th>
                            <td class="py-3">
                                <a href="tel:{{ $delivery->delivery_man_phone }}" class="text-primary-600 hover:text-primary-700">
                                    {{ $delivery->delivery_man_phone }}
                                </a>
                            </td>
                        </tr>
                        @endif
                    </table>
                    <a href="{{ route('admin.users.show', $delivery->deliveryMan->id) }}" class="mt-4 inline-flex items-center justify-center w-full px-4 py-2 bg-info-500 hover:bg-info-600 text-white rounded-lg transition-all">
                        <i class="fas fa-user ml-2"></i>
                        عرض ملف المندوب
                    </a>
                @else
                    <p class="text-secondary-500 text-center py-4">لم يتم تعيين مندوب توصيل بعد</p>
                    <button type="button" onclick="assignMan({{ $delivery->id }})" class="w-full px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-user-plus"></i>
                        تعيين مندوب
                    </button>
                @endif
            </div>
        </div>
    </div>
    
    <div class="lg:col-span-2">
        <!-- Order Info -->
        <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white">معلومات الطلب #{{ $delivery->order->id }}</h5>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <table class="w-full">
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <th class="py-3 text-right text-secondary-500 font-medium w-2/5">المتجر</th>
                            <td class="py-3">
                                <a href="{{ route('admin.stores.show', $delivery->order->grocery->id) }}" class="text-primary-600 hover:text-primary-700">
                                    {{ $delivery->order->grocery->store_name }}
                                </a>
                            </td>
                        </tr>
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <th class="py-3 text-right text-secondary-500 font-medium">العميل</th>
                            <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->order->grocery->owner->full_name ?? '—' }}</td>
                        </tr>
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <th class="py-3 text-right text-secondary-500 font-medium">رقم العميل</th>
                            <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->order->grocery->owner->phone ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="py-3 text-right text-secondary-500 font-medium">عنوان التوصيل</th>
                            <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->order->delivery_address }}</td>
                        </tr>
                    </table>
                    
                    <table class="w-full">
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <th class="py-3 text-right text-secondary-500 font-medium w-2/5">إجمالي الطلب</th>
                            <td class="py-3 text-secondary-800 dark:text-white">{{ number_format($delivery->order->total_amount, 2) }} ريال</td>
                        </tr>
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <th class="py-3 text-right text-secondary-500 font-medium">رسوم التوصيل</th>
                            <td class="py-3 text-secondary-800 dark:text-white">{{ number_format($delivery->order->delivery_fee, 2) }} ريال</td>
                        </tr>
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <th class="py-3 text-right text-secondary-500 font-medium">الإجمالي الكلي</th>
                            <td class="py-3 text-secondary-800 dark:text-white font-bold">{{ number_format($delivery->order->total_amount + $delivery->order->delivery_fee, 2) }} ريال</td>
                        </tr>
                        <tr>
                            <th class="py-3 text-right text-secondary-500 font-medium">حالة الطلب</th>
                            <td class="py-3">
                                @php
                                    $orderStatusColors = [
                                        'مكتمل' => 'bg-emerald-100 text-emerald-700',
                                        'ملغي' => 'bg-rose-100 text-rose-700',
                                    ];
                                    $orderStatusColor = $orderStatusColors[$delivery->order->status] ?? 'bg-amber-100 text-amber-700';
                                @endphp
                                <span class="inline-flex px-2 py-1 rounded-full text-xs {{ $orderStatusColor }}">
                                    {{ $delivery->order->status }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <h6 class="font-bold text-secondary-800 dark:text-white mt-4 mb-3">المنتجات المطلوبة:</h6>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                            <tr class="text-right">
                                <th class="px-4 py-2 text-xs font-semibold text-secondary-500">المنتج</th>
                                <th class="px-4 py-2 text-xs font-semibold text-secondary-500">المحل</th>
                                <th class="px-4 py-2 text-xs font-semibold text-secondary-500">الكمية</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($delivery->order->orderDetails as $detail)
                            <tr class="border-b border-secondary-100 dark:border-secondary-700">
                                <td class="px-4 py-2 text-secondary-700 dark:text-secondary-300">{{ $detail->product->name }}</td>
                                <td class="px-4 py-2 text-secondary-600 dark:text-secondary-400">{{ $detail->store->store_name }}</td>
                                <td class="px-4 py-2 text-secondary-700 dark:text-secondary-300">{{ $detail->quantity }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <a href="{{ route('admin.orders.show', $delivery->order_id) }}" class="mt-4 inline-flex items-center justify-center w-full px-4 py-2 bg-info-500 hover:bg-info-600 text-white rounded-lg transition-all">
                    <i class="fas fa-eye ml-2"></i>
                    عرض تفاصيل الطلب
                </a>
            </div>
        </div>
        
        <!-- Delivery Actions -->
        <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden mt-6">
            <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
                <h5 class="font-bold text-white">إجراءات التوصيل</h5>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h6 class="font-semibold text-secondary-700 dark:text-secondary-300 mb-3">تحديث حالة التوصيل</h6>
                        <form action="{{ route('admin.deliveries.status', $delivery->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <select name="status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white">
                                    <option value="بانتظار" {{ $delivery->status == 'بانتظار' ? 'selected' : '' }}>بانتظار</option>
                                    <option value="تم_الاستلام" {{ $delivery->status == 'تم_الاستلام' ? 'selected' : '' }}>تم الاستلام</option>
                                    <option value="في_الطريق" {{ $delivery->status == 'في_الطريق' ? 'selected' : '' }}>في الطريق</option>
                                    <option value="تم_التسليم" {{ $delivery->status == 'تم_التسليم' ? 'selected' : '' }}>تم التسليم</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-sync-alt"></i>
                                تحديث الحالة
                            </button>
                        </form>
                    </div>
                    
                    <div>
                        <h6 class="font-semibold text-secondary-700 dark:text-secondary-300 mb-3">إجراءات أخرى</h6>
                        <div class="space-y-2">
                            <a href="{{ route('admin.deliveries.track', $delivery->id) }}" class="flex items-center gap-3 px-3 py-2 bg-secondary-50 dark:bg-secondary-700/50 rounded-lg hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition-all">
                                <i class="fas fa-map-marked-alt text-emerald-500 w-5"></i>
                                <span>تتبع التوصيل</span>
                            </a>
                            @if($delivery->status == 'في_الطريق')
                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ $delivery->order->grocery->latitude }},{{ $delivery->order->grocery->longitude }}" target="_blank" class="flex items-center gap-3 px-3 py-2 bg-secondary-50 dark:bg-secondary-700/50 rounded-lg hover:bg-info-50 dark:hover:bg-info-900/20 transition-all">
                                    <i class="fas fa-directions text-info-500 w-5"></i>
                                    <span>اتجاهات الوصول</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assign Modal -->
<div id="assignModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-xl w-full max-w-md mx-4">
        <form id="assignForm" method="POST">
            @csrf
            <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
                <h5 class="font-bold text-secondary-800 dark:text-white">تعيين مندوب توصيل</h5>
                <button type="button" onclick="closeModal('assignModal')" class="text-secondary-400 hover:text-secondary-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-4 space-y-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-2">مندوب التوصيل</label>
                    <select name="delivery_man_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white" required>
                        <option value="">اختر المندوب</option>
                        @foreach(\App\Models\User::where('role', 'مندوب_توصيل')->where('is_active', true)->get() as $man)
                            <option value="{{ $man->id }}">{{ $man->full_name }} - {{ $man->phone }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-2">رقم المندوب</label>
                    <input type="text" name="delivery_man_phone" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white" required>
                </div>
            </div>
            <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex justify-end gap-3">
                <button type="button" onclick="closeModal('assignModal')" class="px-4 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-lg hover:bg-secondary-300 transition-all">إلغاء</button>
                <button type="submit" class="px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">تعيين</button>
            </div>
        </form>
    </div>
</div>

<script>
function assignMan(deliveryId) {
    var form = document.getElementById('assignForm');
    form.action = '{{ url("admin/deliveries") }}/' + deliveryId + '/assign';
    document.getElementById('assignModal').classList.remove('hidden');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}

document.getElementById('assignModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        this.classList.add('hidden');
    }
});
</script>
@endsection