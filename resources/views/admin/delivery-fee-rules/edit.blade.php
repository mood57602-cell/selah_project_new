@extends('admin.layouts.master')

@section('title', 'تعديل قاعدة رسوم توصيل')
@section('page-title', 'تعديل قاعدة رسوم التوصيل')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-edit"></i>
                تعديل بيانات القاعدة
            </h5>
        </div>
        
        <form action="{{ route('admin.delivery-fee-rules.update', $rule->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            منطقة الانطلاق <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-location-arrow"></i>
                            </span>
                            <select name="from_area_id" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('from_area_id') border-red-500 @enderror" required>
                                <option value="">اختر منطقة الانطلاق</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}" {{ old('from_area_id', $rule->from_area_id) == $area->id ? 'selected' : '' }}>
                                        {{ $area->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('from_area_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            منطقة الوصول <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-flag-checkered"></i>
                            </span>
                            <select name="to_area_id" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('to_area_id') border-red-500 @enderror" required>
                                <option value="">اختر منطقة الوصول</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}" {{ old('to_area_id', $rule->to_area_id) == $area->id ? 'selected' : '' }}>
                                        {{ $area->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('to_area_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            الرسوم الأساسية <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-dollar-sign"></i>
                            </span>
                            <input type="number" step="0.01" name="base_fee" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('base_fee') border-red-500 @enderror" value="{{ old('base_fee', $rule->base_fee) }}" required>
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">ريال</span>
                        </div>
                        @error('base_fee')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            رسوم الكيلومتر الإضافي <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-road"></i>
                            </span>
                            <input type="number" step="0.01" name="per_km_fee" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('per_km_fee') border-red-500 @enderror" value="{{ old('per_km_fee', $rule->per_km_fee) }}" required>
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">ريال/كم</span>
                        </div>
                        @error('per_km_fee')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                أقل مسافة <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" step="0.1" name="min_distance_km" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('min_distance_km') border-red-500 @enderror" value="{{ old('min_distance_km', $rule->min_distance_km) }}" required>
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">كم</span>
                            </div>
                            @error('min_distance_km')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                أقصى مسافة <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" step="0.1" name="max_distance_km" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('max_distance_km') border-red-500 @enderror" value="{{ old('max_distance_km', $rule->max_distance_km) }}" required>
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">كم</span>
                            </div>
                            @error('max_distance_km')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Formula Preview -->
            <div class="mt-6 p-4 bg-info-50 dark:bg-info-900/20 rounded-xl border-r-4 border-info-500">
                <div class="flex items-start gap-3">
                    <i class="fas fa-calculator text-info-500 text-xl mt-0.5"></i>
                    <div class="flex-1">
                        <p class="font-semibold text-info-700 dark:text-info-300 mb-2">معادلة حساب الرسوم الحالية:</p>
                        <div class="bg-white dark:bg-secondary-800 rounded-lg p-3 text-center">
                            <code class="text-lg font-bold text-primary-600 dark:text-primary-400">
                                الرسوم = {{ number_format($rule->base_fee, 2) }} + (المسافة × {{ number_format($rule->per_km_fee, 2) }})
                            </code>
                        </div>
                        <p class="text-sm text-info-600 dark:text-info-400 mt-2">
                            <i class="fas fa-chart-line ml-1"></i>
                            تنطبق على المسافات بين {{ $rule->min_distance_km }} كم و {{ $rule->max_distance_km }} كم
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Examples -->
            <div class="mt-6 p-4 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                <p class="font-semibold text-secondary-700 dark:text-secondary-300 mb-3 flex items-center gap-2">
                    <i class="fas fa-chart-simple"></i>
                    أمثلة على الحساب:
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @php
                        $distances = [$rule->min_distance_km, ($rule->min_distance_km + $rule->max_distance_km) / 2, $rule->max_distance_km];
                    @endphp
                    @foreach($distances as $distance)
                        @php $fee = $rule->base_fee + ($distance * $rule->per_km_fee); @endphp
                        <div class="bg-white dark:bg-secondary-800 rounded-lg p-3 text-center">
                            <p class="text-sm text-secondary-500">مسافة {{ number_format($distance, 1) }} كم</p>
                            <p class="text-xl font-bold text-primary-600">{{ number_format($fee, 2) }} <span class="text-xs">ريال</span></p>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="flex gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    تحديث القاعدة
                </button>
                <a href="{{ route('admin.delivery-fee-rules.show', $rule->id) }}" class="px-6 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-eye"></i>
                    عرض التفاصيل
                </a>
                <a href="{{ route('admin.delivery-fee-rules.index') }}" class="px-6 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection