@extends('admin.layouts.master')

@section('title', 'إضافة إعلان ترويجي جديد')
@section('page-title', 'إضافة إعلان ترويجي')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-plus-circle"></i>
                بيانات الإعلان الجديد
            </h5>
            <p class="text-white/80 text-sm mt-1">أدخل معلومات الإعلان الترويجي ومدة العرض</p>
        </div>
        
        <form action="{{ route('admin.promotions.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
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
                                @foreach(\App\Models\Store::where('is_approved', true)->orderBy('store_name')->get() as $store)
                                    <option value="{{ $store->id }}" {{ old('store_id') == $store->id ? 'selected' : '' }}>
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
                            عنوان الإعلان <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('title') border-red-500 @enderror" value="{{ old('title') }}" required placeholder="مثال: عروض العيد">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            الوصف
                        </label>
                        <textarea name="description" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('description') border-red-500 @enderror" rows="4" placeholder="وصف تفصيلي للإعلان">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            الموضع <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-location-dot"></i>
                            </span>
                            <select name="position" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('position') border-red-500 @enderror" required>
                                <option value="">اختر الموضع</option>
                                <option value="top" {{ old('position') == 'top' ? 'selected' : '' }}>أعلى الصفحة</option>
                                <option value="middle" {{ old('position') == 'middle' ? 'selected' : '' }}>وسط الصفحة</option>
                                <option value="bottom" {{ old('position') == 'bottom' ? 'selected' : '' }}>أسفل الصفحة</option>
                            </select>
                        </div>
                        <p class="text-secondary-400 text-xs mt-1">يحدد مكان ظهور الإعلان في التطبيق</p>
                        @error('position')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                تاريخ البدء <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="start_date" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('start_date') border-red-500 @enderror" value="{{ old('start_date', date('Y-m-d')) }}" required>
                            @error('start_date')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                تاريخ الانتهاء <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="end_date" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('end_date') border-red-500 @enderror" value="{{ old('end_date', date('Y-m-d', strtotime('+30 days'))) }}" required>
                            @error('end_date')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            المبلغ <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-money-bill"></i>
                            </span>
                            <input type="number" step="0.01" name="amount" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('amount') border-red-500 @enderror" value="{{ old('amount', '0') }}" required placeholder="0.00">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">ريال</span>
                        </div>
                        @error('amount')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            صورة الإعلان
                        </label>
                        <div class="relative">
                            <input type="file" name="image" id="imageInput" class="hidden" accept="image/*" onchange="previewImage(this)">
                            <div id="imagePreview" class="mb-3 hidden">
                                <img id="previewImg" class="w-32 h-32 object-cover rounded-xl border-2 border-primary-500">
                            </div>
                            <button type="button" onclick="document.getElementById('imageInput').click()" class="w-full px-4 py-3 border-2 border-dashed border-secondary-300 dark:border-secondary-600 rounded-xl text-center hover:border-primary-500 transition-all">
                                <i class="fas fa-cloud-upload-alt text-primary-500 text-2xl mb-2 block"></i>
                                <span class="text-secondary-500">اضغط لرفع الصورة</span>
                                <p class="text-secondary-400 text-xs mt-1">الصيغ المسموحة: jpg, jpeg, png, gif | الحد الأقصى: 2MB</p>
                            </button>
                        </div>
                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="flex items-center gap-3 p-4 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                        <input type="checkbox" name="is_active" id="is_active" value="1" checked class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                        <label for="is_active" class="text-secondary-700 dark:text-secondary-300 cursor-pointer">
                            <span class="font-semibold">نشط</span>
                            <p class="text-xs text-secondary-400 mt-0.5">سيتم عرض الإعلان فور تفعيله</p>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Preview Card -->
            <div class="mt-6 p-4 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                <p class="font-semibold text-secondary-700 dark:text-secondary-300 mb-3 flex items-center gap-2">
                    <i class="fas fa-eye"></i>
                    معاينة الإعلان
                </p>
                <div class="bg-white dark:bg-secondary-800 rounded-xl p-4 border border-secondary-200 dark:border-secondary-700">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div id="previewImageContainer" class="w-32 h-32 bg-secondary-100 dark:bg-secondary-700 rounded-xl flex items-center justify-center">
                            <i class="fas fa-image text-4xl text-secondary-400"></i>
                        </div>
                        <div class="flex-1">
                            <h4 id="previewTitle" class="text-lg font-bold text-secondary-800 dark:text-white">عنوان الإعلان</h4>
                            <p id="previewDescription" class="text-secondary-500 text-sm mt-1">وصف الإعلان</p>
                            <div class="flex flex-wrap gap-3 mt-3 text-sm text-secondary-500">
                                <span><i class="fas fa-store ml-1"></i> <span id="previewStore">اسم المحل</span></span>
                                <span><i class="fas fa-calendar ml-1"></i> <span id="previewDate">تاريخ البدء - تاريخ الانتهاء</span></span>
                                <span><i class="fas fa-map-pin ml-1"></i> <span id="previewPosition">الموضع</span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="flex gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    حفظ الإعلان
                </button>
                <a href="{{ route('admin.promotions.index') }}" class="px-6 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#previewImg').attr('src', e.target.result);
            $('#imagePreview').removeClass('hidden');
            $('#previewImageContainer').html('<img src="' + e.target.result + '" class="w-full h-full object-cover rounded-xl">');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Live preview updates
$(document).ready(function() {
    $('input[name="title"]').on('input', function() {
        $('#previewTitle').text($(this).val() || 'عنوان الإعلان');
    });
    
    $('textarea[name="description"]').on('input', function() {
        $('#previewDescription').text($(this).val() || 'وصف الإعلان');
    });
    
    $('select[name="store_id"]').on('change', function() {
        var text = $(this).find('option:selected').text();
        $('#previewStore').text(text || 'اسم المحل');
    });
    
    $('input[name="start_date"], input[name="end_date"]').on('input', function() {
        var start = $('input[name="start_date"]').val();
        var end = $('input[name="end_date"]').val();
        if (start && end) {
            $('#previewDate').text(start + ' - ' + end);
        } else if (start) {
            $('#previewDate').text(start + ' - تاريخ الانتهاء');
        } else if (end) {
            $('#previewDate').text('تاريخ البدء - ' + end);
        } else {
            $('#previewDate').text('تاريخ البدء - تاريخ الانتهاء');
        }
    });
    
    $('select[name="position"]').on('change', function() {
        var position = $(this).val();
        var positionText = '';
        if (position == 'top') positionText = 'أعلى الصفحة';
        else if (position == 'middle') positionText = 'وسط الصفحة';
        else if (position == 'bottom') positionText = 'أسفل الصفحة';
        else positionText = 'الموضع';
        $('#previewPosition').text(positionText);
    });
});
</script>
@endsection