@extends('admin.layouts.master')

@section('title', 'تعديل منتج')
@section('page-title', 'تعديل المنتج: ' . $product->name)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.products.show', $product->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-eye"></i>
        عرض التفاصيل
    </a>
</div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-edit"></i>
                تعديل بيانات المنتج
            </h5>
            <p class="text-white/80 text-sm mt-1">قم بتحديث معلومات المنتج</p>
        </div>
        
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            المحل <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-store"></i>
                            </span>
                            <select name="store_id" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('store_id') border-red-500 @enderror" required>
                                <option value="">اختر المحل</option>
                                @foreach($stores as $store)
                                    <option value="{{ $store->id }}" {{ old('store_id', $product->store_id) == $store->id ? 'selected' : '' }}>
                                        {{ $store->store_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('store_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            اسم المنتج <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('name') border-red-500 @enderror" value="{{ old('name', $product->name) }}" required>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            الوصف
                        </label>
                        <textarea name="description" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('description') border-red-500 @enderror" rows="5">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            السعر <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-tag"></i>
                            </span>
                            <input type="number" step="0.01" name="price" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('price') border-red-500 @enderror" value="{{ old('price', $product->price) }}" required>
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">ريال</span>
                        </div>
                        @error('price')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            الكمية
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-boxes"></i>
                            </span>
                            <input type="number" name="quantity" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('quantity', $product->quantity) }}" min="0">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">قطعة</span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                نوع الوحدة
                            </label>
                            <input type="text" name="unit_type" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('unit_type', $product->unit_type) }}" placeholder="مثلاً: كرتون، صندوق، كيلو">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                قطع/وحدة
                            </label>
                            <input type="number" name="pieces_per_unit" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('pieces_per_unit', $product->pieces_per_unit ?? 1) }}" min="1">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            الحد الأدنى للطلب
                        </label>
                        <input type="number" step="0.01" name="min_order_quantity" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('min_order_quantity', $product->min_order_quantity ?? 1) }}" min="0">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                عتبة تنبيه المخزون
                            </label>
                            <input type="number" name="low_stock_threshold" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 0) }}" min="0">
                        </div>
                        <div class="flex items-center pt-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="allow_partial_unit" value="1" {{ old('allow_partial_unit', $product->allow_partial_unit) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                                <span class="text-sm text-secondary-700 dark:text-secondary-300">السماح ببيع أجزاء من الوحدة</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3 p-4 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                        <input type="checkbox" name="is_available" id="is_available" value="1" {{ old('is_available', $product->is_available) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                        <label for="is_available" class="text-secondary-700 dark:text-secondary-300 cursor-pointer">
                            <span class="font-semibold">متوفر</span>
                            <p class="text-xs text-secondary-400 mt-0.5">المنتج المتوفر سيظهر للعملاء</p>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Current Stock Info -->
            <div class="mt-6 p-4 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-chart-line text-primary-500"></i>
                        <span class="text-sm text-secondary-600">الكمية الحالية:</span>
                        <span class="font-bold {{ $product->quantity <= ($product->low_stock_threshold ?? 0) ? 'text-rose-600' : 'text-secondary-800' }}">{{ number_format($product->quantity) }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-tag text-primary-500"></i>
                        <span class="text-sm text-secondary-600">السعر الحالي:</span>
                        <span class="font-bold text-primary-600">{{ number_format($product->price, 2) }} ريال</span>
                    </div>
                    @if($product->discounted_price < $product->price)
                    <div class="flex items-center gap-2">
                        <i class="fas fa-percent text-amber-500"></i>
                        <span class="text-sm text-secondary-600">السعر بعد الخصم:</span>
                        <span class="font-bold text-amber-600">{{ number_format($product->discounted_price, 2) }} ريال</span>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="flex gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    تحديث المنتج
                </button>
                <a href="{{ route('admin.products.show', $product->id) }}" class="px-6 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-eye"></i>
                    عرض
                </a>
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection