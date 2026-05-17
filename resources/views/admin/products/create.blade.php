@extends('admin.layouts.master')

@section('title', 'إضافة منتج جديد')
@section('page-title', 'إضافة منتج جديد')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-plus-circle"></i>
                بيانات المنتج الجديد
            </h5>
            <p class="text-white/80 text-sm mt-1">أدخل معلومات المنتج الذي تريد إضافته</p>
        </div>
        
        <form action="{{ route('admin.products.store') }}" method="POST" class="p-6">
            @csrf
            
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
                                    <option value="{{ $store->id }}" {{ old('store_id', request('store_id')) == $store->id ? 'selected' : '' }}>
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
                        <input type="text" name="name" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('name') border-red-500 @enderror" value="{{ old('name') }}" required>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            الوصف
                        </label>
                        <textarea name="description" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('description') border-red-500 @enderror" rows="5" placeholder="وصف المنتج...">{{ old('description') }}</textarea>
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
                            <input type="number" step="0.01" name="price" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('price') border-red-500 @enderror" value="{{ old('price') }}" required>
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
                            <input type="number" name="quantity" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" value="{{ old('quantity', 0) }}" min="0">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">قطعة</span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                نوع الوحدة
                            </label>
                            <input type="text" name="unit_type" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('unit_type') }}" placeholder="مثلاً: كرتون، صندوق، كيلو">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                قطع/وحدة
                            </label>
                            <input type="number" name="pieces_per_unit" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('pieces_per_unit', 1) }}" min="1">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            الحد الأدنى للطلب
                        </label>
                        <input type="number" step="0.01" name="min_order_quantity" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('min_order_quantity', 1) }}" min="0">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                عتبة تنبيه المخزون
                            </label>
                            <input type="number" name="low_stock_threshold" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('low_stock_threshold', 0) }}" min="0">
                        </div>
                        <div class="flex items-center pt-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="allow_partial_unit" value="1" {{ old('allow_partial_unit') ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                                <span class="text-sm text-secondary-700 dark:text-secondary-300">السماح ببيع أجزاء من الوحدة</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3 p-4 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                        <input type="checkbox" name="is_available" id="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                        <label for="is_available" class="text-secondary-700 dark:text-secondary-300 cursor-pointer">
                            <span class="font-semibold">متوفر</span>
                            <p class="text-xs text-secondary-400 mt-0.5">المنتج المتوفر سيظهر للعملاء</p>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Info Alert -->
            <div class="mt-6 p-4 bg-info-50 dark:bg-info-900/20 rounded-xl border-r-4 border-info-500">
                <div class="flex items-start gap-3">
                    <i class="fas fa-info-circle text-info-500 text-lg mt-0.5"></i>
                    <div class="text-sm text-info-700 dark:text-info-300">
                        <strong class="block mb-1">ملاحظات:</strong>
                        <ul class="list-disc list-inside space-y-1">
                            <li>يمكنك إضافة العروض على المنتج بعد إنشائه من صفحة تفاصيل المنتج</li>
                            <li>إذا كانت الكمية 0، سيتم تعطيل المنتج تلقائياً</li>
                            <li>الحد الأدنى للطلب يمكن أن يساعد في تنظيم المبيعات بالجملة</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="flex gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    حفظ المنتج
                </button>
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection