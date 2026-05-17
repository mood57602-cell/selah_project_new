@extends('admin.layouts.master')

@section('title', 'تعديل محل')
@section('page-title', 'تعديل بيانات المحل: ' . $store->store_name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
        <form action="{{ route('admin.stores.update', $store->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            المالك <span class="text-red-500">*</span>
                        </label>
                        <select name="user_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 @error('user_id') border-red-500 @enderror" required>
                            <option value="">اختر المالك</option>
                            @foreach($owners as $owner)
                                <option value="{{ $owner->id }}" {{ old('user_id', $store->user_id) == $owner->id ? 'selected' : '' }}>
                                    {{ $owner->full_name }} - {{ $owner->phone }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            نوع المحل <span class="text-red-500">*</span>
                        </label>
                        <select name="store_type" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 @error('store_type') border-red-500 @enderror" required>
                            <option value="">اختر النوع</option>
                            <option value="تاجر" {{ old('store_type', $store->store_type) == 'تاجر' ? 'selected' : '' }}>تاجر</option>
                            <option value="بقالة" {{ old('store_type', $store->store_type) == 'بقالة' ? 'selected' : '' }}>بقالة</option>
                        </select>
                        @error('store_type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            اسم المحل <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="store_name" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 @error('store_name') border-red-500 @enderror" value="{{ old('store_name', $store->store_name) }}" required>
                        @error('store_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            المنطقة
                        </label>
                        <select name="area_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 @error('area_id') border-red-500 @enderror">
                            <option value="">اختر المنطقة</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}" {{ old('area_id', $store->area_id) == $area->id ? 'selected' : '' }}>
                                    {{ $area->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('area_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            خط العرض (Latitude) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" step="any" name="latitude" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 @error('latitude') border-red-500 @enderror" value="{{ old('latitude', $store->latitude) }}" required>
                        @error('latitude')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            خط الطول (Longitude) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" step="any" name="longitude" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 @error('longitude') border-red-500 @enderror" value="{{ old('longitude', $store->longitude) }}" required>
                        @error('longitude')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            العنوان <span class="text-red-500">*</span>
                        </label>
                        <textarea name="address" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 @error('address') border-red-500 @enderror" rows="3" required>{{ old('address', $store->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            @if($store->store_type == 'تاجر')
            <div class="mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <h5 class="font-bold text-secondary-800 dark:text-white mb-3">المعلومات التجارية</h5>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                        المعلومات التجارية (JSON)
                    </label>
                    <textarea name="commercial_info" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 font-mono text-sm" rows="5">{{ old('commercial_info', json_encode($store->commercial_info, JSON_PRETTY_PRINT)) }}</textarea>
                    <p class="text-secondary-400 text-xs mt-1">أدخل المعلومات التجارية بصيغة JSON</p>
                    @error('commercial_info')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            @endif
            
            <div class="flex flex-wrap gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <button type="submit" class="px-6 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i> تحديث
                </button>
                <a href="{{ route('admin.stores.show', $store->id) }}" class="px-6 py-2 bg-info-500 hover:bg-info-600 text-white rounded-lg transition-all flex items-center gap-2">
                    <i class="fas fa-eye"></i> عرض
                </a>
                <a href="{{ route('admin.stores.index') }}" class="px-6 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-lg hover:bg-secondary-300 transition-all flex items-center gap-2">
                    <i class="fas fa-times"></i> إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection