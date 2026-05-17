<div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
        <h5 class="font-bold text-white flex items-center gap-2">
            <i class="fas fa-truck"></i>
            معلومات التوصيل
        </h5>
    </div>
    <div class="p-4">
        @if($order->delivery)
            <div class="space-y-3">
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 text-sm">حالة التوصيل</span>
                    @php
                        $deliveryColors = [
                            'بانتظار' => 'bg-amber-100 text-amber-700',
                            'تم_الاستلام' => 'bg-sky-100 text-sky-700',
                            'في_الطريق' => 'bg-primary-100 text-primary-700',
                            'تم_التسليم' => 'bg-emerald-100 text-emerald-700'
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs {{ $deliveryColors[$order->delivery->status] ?? 'bg-secondary-100' }}">
                        {{ $order->delivery->status }}
                    </span>
                </div>
                @if($order->delivery->deliveryMan)
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 text-sm">مندوب التوصيل</span>
                    <div class="text-left">
                        <div class="text-secondary-800 dark:text-white text-sm">{{ $order->delivery->deliveryMan->full_name }}</div>
                        <div class="text-xs text-secondary-500">{{ $order->delivery->deliveryMan->phone }}</div>
                    </div>
                </div>
                @endif
                @if($order->delivery->delivery_man_phone)
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 text-sm">رقم المندوب</span>
                    <a href="tel:{{ $order->delivery->delivery_man_phone }}" class="text-primary-600 text-sm">
                        {{ $order->delivery->delivery_man_phone }}
                    </a>
                </div>
                @endif
                @if($order->delivery->picked_up_at)
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 text-sm">تاريخ الاستلام</span>
                    <span class="text-secondary-800 dark:text-white text-sm">{{ $order->delivery->picked_up_at->format('Y-m-d H:i') }}</span>
                </div>
                @endif
                @if($order->delivery->delivered_at)
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500 text-sm">تاريخ التسليم</span>
                    <span class="text-secondary-800 dark:text-white text-sm">{{ $order->delivery->delivered_at->format('Y-m-d H:i') }}</span>
                </div>
                @endif
            </div>
            
            <!-- Update Delivery Status -->
            <form action="{{ route('admin.deliveries.status', $order->delivery->id) }}" method="POST" class="mt-4 pt-3 border-t border-secondary-200 dark:border-secondary-700">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm text-secondary-600 mb-1">تحديث حالة التوصيل</label>
                    <select name="status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800">
                        <option value="بانتظار" {{ $order->delivery->status == 'بانتظار' ? 'selected' : '' }}>بانتظار</option>
                        <option value="تم_الاستلام" {{ $order->delivery->status == 'تم_الاستلام' ? 'selected' : '' }}>تم الاستلام</option>
                        <option value="في_الطريق" {{ $order->delivery->status == 'في_الطريق' ? 'selected' : '' }}>في الطريق</option>
                        <option value="تم_التسليم" {{ $order->delivery->status == 'تم_التسليم' ? 'selected' : '' }}>تم التسليم</option>
                    </select>
                </div>
                <button type="submit" class="w-full px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg transition-all">
                    <i class="fas fa-sync ml-2"></i> تحديث الحالة
                </button>
            </form>
        @else
            <p class="text-secondary-500 text-sm mb-3">لم يتم تعيين مندوب توصيل بعد</p>
            
            <!-- Assign Delivery Man -->
            <form action="{{ route('admin.orders.assign-delivery', $order->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm text-secondary-600 mb-1">مندوب التوصيل</label>
                    <select name="delivery_man_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800" required>
                        <option value="">اختر المندوب</option>
                        @foreach(\App\Models\User::where('role', 'مندوب_توصيل')->where('is_active', true)->get() as $man)
                            <option value="{{ $man->id }}">
                                {{ $man->full_name }} - {{ $man->phone }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block text-sm text-secondary-600 mb-1">رقم المندوب</label>
                    <input type="text" name="delivery_man_phone" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" required>
                </div>
                <button type="submit" class="w-full px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                    <i class="fas fa-truck ml-2"></i> تعيين مندوب
                </button>
            </form>
        @endif
        
        <!-- Track Delivery -->
        @if($order->delivery)
        <div class="mt-3 pt-3 border-t border-secondary-200 dark:border-secondary-700">
            <a href="{{ route('admin.deliveries.track', $order->delivery->id) }}" class="inline-flex items-center justify-center w-full gap-2 px-4 py-2 bg-info-500 hover:bg-info-600 text-white rounded-lg transition-all">
                <i class="fas fa-map-marked-alt"></i>
                تتبع التوصيل
            </a>
        </div>
        @endif
    </div>
</div>