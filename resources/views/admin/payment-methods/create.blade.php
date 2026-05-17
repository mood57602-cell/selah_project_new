@extends('admin.layouts.master')

@section('title', 'إضافة طريقة دفع جديدة')
@section('page-title', 'إضافة طريقة دفع جديدة')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-plus-circle"></i>
                بيانات طريقة الدفع الجديدة
            </h5>
        </div>
        
        <form action="{{ route('admin.payment-methods.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                        اسم طريقة الدفع <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                            <i class="fas fa-credit-card"></i>
                        </span>
                        <input type="text" name="name" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('name') border-red-500 @enderror" value="{{ old('name') }}" required placeholder="مثال: فيزا, ماستركارد, كاش, آجل">
                    </div>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex items-center gap-3 p-4 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="relative">
                        <input type="checkbox" name="is_active" id="is_active" value="1" checked class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                    </div>
                    <label for="is_active" class="text-secondary-700 dark:text-secondary-300 cursor-pointer">
                        <span class="font-semibold">نشط</span>
                        <p class="text-xs text-secondary-400 mt-0.5">طريقة الدفع النشطة ستظهر للمستخدمين</p>
                    </label>
                </div>
                
                <!-- Info Alert -->
                <div class="p-4 bg-info-50 dark:bg-info-900/20 rounded-xl border-r-4 border-info-500">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-info-circle text-info-500 text-lg mt-0.5"></i>
                        <div class="text-sm text-info-700 dark:text-info-300">
                            <strong class="block mb-2">ملاحظات مهمة:</strong>
                            <ul class="list-disc list-inside space-y-1">
                                <li>طريقة الدفع "آجل" تتطلب موافقة التاجر على الطلب</li>
                                <li>يمكنك تعطيل أي طريقة دفع في أي وقت</li>
                                <li>طرق الدفع غير النشطة لن تظهر للمستخدمين في التطبيق</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="flex gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    حفظ
                </button>
                <a href="{{ route('admin.payment-methods.index') }}" class="px-6 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection