<div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-info-500 to-info-600">
        <h5 class="font-bold text-white flex items-center gap-2">
            <i class="fas fa-user"></i>
            معلومات العميل
        </h5>
    </div>
    <div class="p-4">
        @if($order->grocery)
            <div class="space-y-3">
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 text-sm">اسم المحل</span>
                    <a href="{{ route('admin.stores.show', $order->grocery->id) }}" class="text-primary-600 font-semibold text-sm">
                        {{ $order->grocery->store_name }}
                    </a>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 text-sm">المالك</span>
                    <span class="text-secondary-800 dark:text-white text-sm">{{ $order->grocery->owner->full_name ?? '—' }}</span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 text-sm">رقم الهاتف</span>
                    <a href="tel:{{ $order->grocery->owner->phone ?? '' }}" class="text-primary-600 text-sm">
                        {{ $order->grocery->owner->phone ?? '—' }}
                    </a>
                </div>
                @if($order->grocery->owner->email)
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 text-sm">البريد الإلكتروني</span>
                    <a href="mailto:{{ $order->grocery->owner->email }}" class="text-primary-600 text-sm">
                        {{ $order->grocery->owner->email }}
                    </a>
                </div>
                @endif
                <div class="flex justify-between items-center pb-2 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 text-sm">عنوان التوصيل</span>
                    <span class="text-secondary-800 dark:text-white text-sm text-left">{{ $order->delivery_address }}</span>
                </div>
                @if($order->grocery->latitude && $order->grocery->longitude)
                <div class="pt-2">
                    <a href="https://www.google.com/maps?q={{ $order->grocery->latitude }},{{ $order->grocery->longitude }}" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 bg-info-100 text-info-600 rounded-lg hover:bg-info-500 hover:text-white transition-all text-sm">
                        <i class="fas fa-map-marker-alt"></i>
                        عرض على الخريطة
                    </a>
                </div>
                @endif
            </div>
        @else
            <p class="text-secondary-500 text-sm">لا توجد معلومات للعميل</p>
        @endif
    </div>
</div>