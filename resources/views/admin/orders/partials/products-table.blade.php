<div class="overflow-x-auto">
    <table class="w-full">
        <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
            <tr class="text-right">
                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المنتج</th>
                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المحل</th>
                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الكمية</th>
                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">السعر</th>
                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderDetails as $index => $detail)
            <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                <td class="px-4 py-3 text-secondary-500">{{ $index + 1 }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('admin.products.show', $detail->product->id) }}" class="text-primary-600 hover:text-primary-700">
                        {{ $detail->product->name }}
                    </a>
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('admin.stores.show', $detail->store->id) }}" class="text-secondary-700 dark:text-secondary-300 hover:text-primary-600">
                        {{ $detail->store->store_name }}
                    </a>
                </td>
                <td class="px-4 py-3 text-secondary-800 dark:text-white">{{ $detail->quantity }}</span></td>
                <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">{{ number_format($detail->price_at_time, 2) }} ريال</span></td>
                <td class="px-4 py-3 font-semibold text-secondary-800 dark:text-white">{{ number_format($detail->subtotal, 2) }} ريال</span></td>
            </td>
            @endforeach
        </tbody>
        <tfoot class="bg-secondary-50 dark:bg-secondary-700/50 border-t border-secondary-200 dark:border-secondary-700">
            <tr>
                <th colspan="5" class="px-4 py-3 text-left text-sm text-secondary-600">إجمالي المنتجات</th>
                <th class="px-4 py-3 text-secondary-800 dark:text-white font-bold">{{ number_format($order->total_amount, 2) }} ريال</th>
            </tr>
            <tr>
                <th colspan="5" class="px-4 py-3 text-left text-sm text-secondary-600">رسوم التوصيل</th>
                <th class="px-4 py-3 text-secondary-800 dark:text-white font-bold">{{ number_format($order->delivery_fee, 2) }} ريال</th>
            </tr>
            <tr class="bg-primary-50 dark:bg-primary-900/20">
                <th colspan="5" class="px-4 py-3 text-left text-sm font-bold text-primary-700">الإجمالي الكلي</th>
                <th class="px-4 py-3 text-primary-700 font-bold text-lg">{{ number_format($order->total_amount + $order->delivery_fee, 2) }} ريال</th>
             </tr>
        </tfoot>
    </table>
</div>