@extends('admin.layouts.master')

@section('title', 'تعديل إعلان ترويجي')
@section('page-title', 'تعديل الإعلان: ' . $promotion->title)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.promotions.show', $promotion->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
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
                تعديل بيانات الإعلان
            </h5>
        </div>
        
        <form action="{{ route('admin.promotions.update', $promotion->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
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
                                @foreach(\App\Models\Store::where('is_approved', true)->orderBy('store_name')->get() as $store)
                                    <option value="{{ $store->id }}" {{ old('store_id', $promotion->store_id) == $store->id ? 'selected' : '' }}>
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
                        <input type="text" name="title" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('title') border-red-500 @enderror" value="{{ old('title', $promotion->title) }}" required>
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            الوصف
                        </label>
                        <textarea name="description" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('description') border-red-500 @enderror" rows="4">{{ old('description', $promotion->description) }}</textarea>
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
                                <option value="top" {{ old('position', $promotion->position) == 'top' ? 'selected' : '' }}>أعلى الصفحة</option>
                                <option value="middle" {{ old('position', $promotion->position) == 'middle' ? 'selected' : '' }}>وسط الصفحة</option>
                                <option value="bottom" {{ old('position', $promotion->position) == 'bottom' ? 'selected' : '' }}>أسفل الصفحة</option>
                            </select>
                        </div>
                        @error('position')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                تاريخ البدء <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="start_date" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('start_date') border-red-500 @enderror" value="{{ old('start_date', $promotion->start_date->format('Y-m-d')) }}" required>
                            @error('start_date')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                تاريخ الانتهاء <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="end_date" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('end_date') border-red-500 @enderror" value="{{ old('end_date', $promotion->end_date->format('Y-m-d')) }}" required>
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
                            <input type="number" step="0.01" name="amount" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('amount') border-red-500 @enderror" value="{{ old('amount', $promotion->amount) }}" required>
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
                        @if($promotion->image_url)
                            <div class="mb-3">
                                <img src="{{ $promotion->image_url }}" alt="الإعلان" class="w-24 h-24 object-cover rounded-xl border-2 border-primary-500">
                                <label class="inline-flex items-center gap-2 mt-2 cursor-pointer text-sm text-rose-600 hover:text-rose-700">
                                    <input type="checkbox" name="remove_image" value="1" class="rounded border-secondary-300 text-rose-500">
                                    <i class="fas fa-trash-alt"></i> حذف الصورة الحالية
                                </label>
                            </div>
                        @endif
                        <div class="relative">
                            <input type="file" name="image" id="imageInput" class="hidden" accept="image/*" onchange="previewImage(this)">
                            <div id="imagePreview" class="mb-3 hidden">
                                <img id="previewImg" class="w-24 h-24 object-cover rounded-xl border-2 border-primary-500">
                            </div>
                            <button type="button" onclick="document.getElementById('imageInput').click()" class="w-full px-4 py-3 border-2 border-dashed border-secondary-300 dark:border-secondary-600 rounded-xl text-center hover:border-primary-500 transition-all">
                                <i class="fas fa-cloud-upload-alt text-primary-500 text-2xl mb-2 block"></i>
                                <span class="text-secondary-500">تغيير الصورة</span>
                                <p class="text-secondary-400 text-xs mt-1">الصيغ المسموحة: jpg, jpeg, png, gif | الحد الأقصى: 2MB</p>
                            </button>
                        </div>
                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="flex items-center gap-3 p-4 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ $promotion->is_active ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                        <label for="is_active" class="text-secondary-700 dark:text-secondary-300 cursor-pointer">
                            <span class="font-semibold">نشط</span>
                            <p class="text-xs text-secondary-400 mt-0.5">سيتم عرض الإعلان فور تفعيله</p>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Current Status Info -->
            <div class="mt-6 p-4 bg-info-50 dark:bg-info-900/20 rounded-xl border-r-4 border-info-500">
                <div class="flex items-start gap-3">
                    <i class="fas fa-info-circle text-info-500 text-lg mt-0.5"></i>
                    <div class="text-sm text-info-700 dark:text-info-300">
                        <strong>معلومات الإعلان الحالي:</strong>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mt-2">
                            <div>
                                <span class="text-xs">حالة الدفع:</span>
                                <span class="font-semibold">{{ $promotion->payment_status }}</span>
                            </div>
                            <div>
                                <span class="text-xs">تاريخ الإنشاء:</span>
                                <span class="font-semibold">{{ $promotion->created_at->format('Y-m-d') }}</span>
                            </div>
                            <div>
                                <span class="text-xs">تم الإنشاء بواسطة:</span>
                                <span class="font-semibold">{{ optional($promotion->creator)->full_name ?? '—' }}</span>
                            </div>
                            <div>
                                <span class="text-xs">الحالة الحالية:</span>
                                <span class="font-semibold">{{ $promotion->is_currently_active ? 'نشط حالياً' : ($promotion->is_active ? 'نشط (خارج الفترة)' : 'غير نشط') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="flex gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    تحديث الإعلان
                </button>
                <a href="{{ route('admin.promotions.show', $promotion->id) }}" class="px-6 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-eye"></i>
                    عرض
                </a>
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
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection