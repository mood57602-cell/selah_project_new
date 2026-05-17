@extends('admin.layouts.master')

@section('title', 'إضافة مستند مطلوب جديد')
@section('page-title', 'إضافة مستند مطلوب')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-plus-circle"></i>
                بيانات المستند الجديد
            </h5>
            <p class="text-white/80 text-sm mt-1">أدخل معلومات المستند الذي سيطلب من المستخدمين رفعه</p>
        </div>
        
        <form action="{{ route('admin.required-documents.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            الدور <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-user-tag"></i>
                            </span>
                            <select name="user_role" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('user_role') border-red-500 @enderror" required>
                                <option value="">اختر الدور</option>
                                <option value="مالك_محل" {{ old('user_role') == 'مالك_محل' ? 'selected' : '' }}>مالك محل</option>
                            </select>
                        </div>
                        @error('user_role')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            نوع المستند <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-code"></i>
                            </span>
                            <input type="text" name="document_type" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('document_type') border-red-500 @enderror" value="{{ old('document_type') }}" required placeholder="مثال: id_card, commercial_register">
                        </div>
                        <p class="text-secondary-400 text-xs mt-1">معرف فريد للمستند (بالحروف اللاتينية، بدون مسافات)</p>
                        @error('document_type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            اسم المستند <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-file-signature"></i>
                            </span>
                            <input type="text" name="document_name" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('document_name') border-red-500 @enderror" value="{{ old('document_name') }}" required placeholder="مثال: الهوية الوطنية, السجل التجاري">
                        </div>
                        @error('document_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="flex items-center gap-3 p-4 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                        <input type="checkbox" name="is_required" id="is_required" value="1" checked class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                        <label for="is_required" class="text-secondary-700 dark:text-secondary-300 cursor-pointer">
                            <span class="font-semibold">إجباري</span>
                            <p class="text-xs text-secondary-400 mt-0.5">المستندات الإجبارية لا يمكن للمستخدم تجاوزها</p>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Warning Alert -->
            <div class="mt-6 p-4 bg-amber-50 dark:bg-amber-900/20 rounded-xl border-r-4 border-amber-500">
                <div class="flex items-start gap-3">
                    <i class="fas fa-exclamation-triangle text-amber-500 text-lg mt-0.5"></i>
                    <div class="text-sm text-amber-700 dark:text-amber-300">
                        <strong class="block mb-2">تنبيهات مهمة:</strong>
                        <ul class="list-disc list-inside space-y-1">
                            <li>تغيير نوع المستند لاحقاً قد يؤثر على المستندات المرفوعة سابقاً</li>
                            <li>المستندات الإجبارية تمنع المستخدم من إكمال التسجيل بدونها</li>
                            <li>يجب أن يكون نوع المستند فريداً (لا يمكن تكرار نفس النوع)</li>
                            <li>يُفضل استخدام أسماء إنجليزية قصيرة لنوع المستند</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="flex gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    حفظ المستند
                </button>
                <a href="{{ route('admin.required-documents.index') }}" class="px-6 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection