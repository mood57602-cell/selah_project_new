@extends('admin.layouts.master')

@section('title', 'إنشاء طلب جديد')
@section('page-title', 'إنشاء طلب جديد')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-plus-circle"></i>
                بيانات الطلب الجديد
            </h5>
            <p class="text-white/80 text-sm mt-1">أدخل معلومات الطلب والمنتجات المطلوبة</p>
        </div>
        
        <form action="{{ route('admin.orders.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            المحل (العميل) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-store"></i>
                            </span>
                            <select name="store_id" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('store_id') border-red-500 @enderror" required>
                                <option value="">اختر المحل</option>
                                @foreach($stores as $s)
                                    <option value="{{ $s->id }}" {{ old('store_id') == $s->id ? 'selected' : '' }}>{{ $s->store_name }} - {{ $s->owner->full_name ?? '—' }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('store_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            طريقة الدفع
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-credit-card"></i>
                            </span>
                            <select name="payment_method_id" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500">
                                <option value="">دفع عند الاستلام (افتراضي)</option>
                                @foreach($paymentMethods as $pm)
                                    <option value="{{ $pm->id }}" {{ old('payment_method_id') == $pm->id ? 'selected' : '' }}>{{ $pm->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                        عنوان التوصيل <span class="text-red-500">*</span>
                    </label>
                    <textarea name="delivery_address" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('delivery_address') border-red-500 @enderror" rows="3" required>{{ old('delivery_address') }}</textarea>
                    @error('delivery_address')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Products Section -->
            <div class="mt-6">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-secondary-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-boxes text-primary-500"></i>
                        المنتجات المطلوبة
                    </h5>
                    <button type="button" id="addProductLine" class="inline-flex items-center gap-2 px-4 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all">
                        <i class="fas fa-plus"></i>
                        إضافة منتج
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px]" id="productsTable">
                        <thead class="bg-secondary-50 dark:bg-secondary-700/50 rounded-xl">
                            <tr class="text-right">
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500 rounded-tr-xl">المنتج</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500 w-28">الكمية</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500 w-16">السعر</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500 w-16">الإجمالي</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500 w-12 rounded-tl-xl"></th>
                            </tr>
                        </thead>
                        <tbody id="productsBody">
                            <tr class="product-row border-b border-secondary-100 dark:border-secondary-700">
                                <td class="px-4 py-3">
                                    <select name="product_id[]" class="product-select w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg text-sm bg-white dark:bg-secondary-800 focus:ring-2 focus:ring-primary-500">
                                        <option value="">اختر المنتج</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-name="{{ $p->name }}" data-store="{{ $p->store->store_name ?? '—' }}">
                                                {{ $p->store->store_name ?? '—' }} - {{ $p->name }} - {{ number_format($p->price,2) }} ريال
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="quantity[]" class="product-quantity w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg text-sm bg-white dark:bg-secondary-800" value="1" step="0.01" min="0.01">
                                </td>
                                <td class="px-4 py-3">
                                    <span class="product-price text-secondary-600">0.00</span>
                                    <span class="text-xs text-secondary-400">ريال</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="product-subtotal font-semibold text-primary-600">0.00</span>
                                    <span class="text-xs text-secondary-400">ريال</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" class="remove-product-line w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-500 hover:text-white transition-all">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-secondary-50 dark:bg-secondary-700/50">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-left font-semibold text-secondary-700">إجمالي المنتجات</td>
                                <td class="px-4 py-3">
                                    <span id="totalProductsAmount" class="font-bold text-primary-600 text-lg">0.00</span>
                                    <span class="text-xs text-secondary-400">ريال</span>
                                </td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-left font-semibold text-secondary-700">رسوم التوصيل</td>
                                <td class="px-4 py-3">
                                    <span id="deliveryFeeDisplay" class="text-secondary-600">سيتم حسابها تلقائياً</span>
                                </td>
                                <td></td>
                            </tr>
                            <tr class="border-t-2 border-primary-200 dark:border-primary-800">
                                <td colspan="3" class="px-4 py-3 text-left font-bold text-secondary-800 text-lg">الإجمالي الكلي</td>
                                <td class="px-4 py-3">
                                    <span id="grandTotal" class="font-bold text-primary-700 text-xl">0.00</span>
                                    <span class="text-xs text-secondary-400">ريال</span>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            <!-- Notes -->
            <div class="mt-6">
                <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                    ملاحظات
                </label>
                <textarea name="notes" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" rows="3">{{ old('notes') }}</textarea>
            </div>
            
            <!-- Form Actions -->
            <div class="flex gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    إنشاء الطلب
                </button>
                <a href="{{ route('admin.orders.index') }}" class="px-6 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize Select2 if available
    if ($.fn.select2) {
        $('.product-select').select2({
            theme: 'bootstrap-5',
            language: 'ar',
            width: '100%',
            placeholder: 'اختر المنتج'
        });
    }
    
    // Calculate row total
    function calculateRowTotal(row) {
        var price = parseFloat(row.find('.product-select option:selected').data('price')) || 0;
        var quantity = parseFloat(row.find('.product-quantity').val()) || 0;
        var total = price * quantity;
        
        row.find('.product-price').text(price.toFixed(2));
        row.find('.product-subtotal').text(total.toFixed(2));
        
        return total;
    }
    
    // Calculate all totals
    function calculateAllTotals() {
        var total = 0;
        $('.product-row').each(function() {
            total += calculateRowTotal($(this));
        });
        
        $('#totalProductsAmount').text(total.toFixed(2));
        
        // Calculate delivery fee (will be calculated on server side)
        var deliveryFee = 0;
        $('#deliveryFeeDisplay').text('سيتم حسابها تلقائياً');
        $('#grandTotal').text(total.toFixed(2));
    }
    
    // Add new product row
    $('#addProductLine').on('click', function() {
        var newRow = $('.product-row:first').clone();
        newRow.find('select').val('');
        newRow.find('.product-quantity').val('1');
        newRow.find('.product-price').text('0.00');
        newRow.find('.product-subtotal').text('0.00');
        
        if ($.fn.select2) {
            newRow.find('select').select2({
                theme: 'bootstrap-5',
                language: 'ar',
                width: '100%'
            });
        }
        
        $('#productsBody').append(newRow);
    });
    
    // Remove product row
    $(document).on('click', '.remove-product-line', function() {
        if ($('.product-row').length > 1) {
            $(this).closest('.product-row').remove();
            calculateAllTotals();
        }
    });
    
    // Recalculate on change
    $(document).on('change', '.product-select, .product-quantity', function() {
        calculateAllTotals();
    });
    
    // Auto calculate on quantity change
    $(document).on('input', '.product-quantity', function() {
        calculateAllTotals();
    });
});
</script>
@endsection