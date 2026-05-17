@extends('admin.layouts.master')

@section('title', 'إضافة مستخدم جديد')
@section('page-title', 'إضافة مستخدم جديد')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Progress Steps -->
    <div class="flex justify-between mb-8 px-4">
        <div class="step-item text-center flex-1 relative" data-step="1">
            <div class="step-circle w-10 h-10 mx-auto rounded-full bg-primary-500 text-white flex items-center justify-center font-bold relative z-10">1</div>
            <div class="step-label text-sm mt-2 text-primary-600 font-semibold">المعلومات الأساسية</div>
            <div class="step-line absolute top-5 right-0 w-full h-0.5 bg-secondary-200 -z-0"></div>
        </div>
        <div class="step-item text-center flex-1 relative" data-step="2">
            <div class="step-circle w-10 h-10 mx-auto rounded-full bg-secondary-200 text-secondary-500 flex items-center justify-center font-bold relative z-10">2</div>
            <div class="step-label text-sm mt-2 text-secondary-500">العنوان والموقع</div>
            <div class="step-line absolute top-5 right-0 w-full h-0.5 bg-secondary-200 -z-0"></div>
        </div>
        <div class="step-item text-center flex-1 relative" data-step="3">
            <div class="step-circle w-10 h-10 mx-auto rounded-full bg-secondary-200 text-secondary-500 flex items-center justify-center font-bold relative z-10">3</div>
            <div class="step-label text-sm mt-2 text-secondary-500">معلومات الهوية</div>
            <div class="step-line absolute top-5 right-0 w-full h-0.5 bg-secondary-200 -z-0"></div>
        </div>
        <div class="step-item text-center flex-1 relative" data-step="4">
            <div class="step-circle w-10 h-10 mx-auto rounded-full bg-secondary-200 text-secondary-500 flex items-center justify-center font-bold relative z-10">4</div>
            <div class="step-label text-sm mt-2 text-secondary-500">معلومات الحساب</div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-primary-50 to-primary-100 dark:from-primary-900 dark:to-primary-800">
            <h5 class="text-xl font-bold text-secondary-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-user-plus text-primary-500"></i>
                بيانات المستخدم الجديد
            </h5>
            <p class="text-secondary-500 text-sm mt-1">جميع الحقول المطلوبة موسومة بعلامة <span class="text-red-500">*</span></p>
        </div>

        <div class="p-6">
            <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data" id="userForm">
                @csrf

                <!-- Section 1: Basic Info -->
                <div class="form-section active" id="section1">
                    <div class="flex items-center gap-3 mb-6 pb-3 border-b border-secondary-200">
                        <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold">1</div>
                        <h6 class="font-bold text-secondary-800 dark:text-white text-lg">المعلومات الأساسية</h6>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الاسم الأول <span class="text-red-500">*</span></label>
                            <input type="text" name="first_name" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('first_name') border-red-500 @enderror" value="{{ old('first_name') }}" required>
                            @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">اسم الأب <span class="text-red-500">*</span></label>
                            <input type="text" name="father_name" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('father_name') border-red-500 @enderror" value="{{ old('father_name') }}" required>
                            @error('father_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">اسم الجد</label>
                            <input type="text" name="grandfather_name" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('grandfather_name') }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الاسم الأخير <span class="text-red-500">*</span></label>
                            <input type="text" name="last_name" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('last_name') border-red-500 @enderror" value="{{ old('last_name') }}" required>
                            @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الجنس <span class="text-red-500">*</span></label>
                            <select name="gender" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('gender') border-red-500 @enderror" required>
                                <option value="">اختر الجنس</option>
                                <option value="ذكر" {{ old('gender') == 'ذكر' ? 'selected' : '' }}>ذكر</option>
                                <option value="أنثى" {{ old('gender') == 'أنثى' ? 'selected' : '' }}>أنثى</option>
                            </select>
                            @error('gender')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الميلاد <span class="text-red-500">*</span></label>
                            <input type="date" name="birth_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('birth_date') border-red-500 @enderror" value="{{ old('birth_date') }}" required>
                            @error('birth_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الجنسية <span class="text-red-500">*</span></label>
                            <input type="text" name="nationality" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('nationality') border-red-500 @enderror" value="{{ old('nationality') }}" required>
                            @error('nationality')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">رقم الهاتف <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('phone') border-red-500 @enderror" value="{{ old('phone') }}" required dir="ltr">
                            <p class="text-secondary-400 text-xs mt-1">أدخل رقم الهاتف بدون رمز البلد</p>
                            @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">البريد الإلكتروني</label>
                            <input type="email" name="email" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('email') border-red-500 @enderror" value="{{ old('email') }}" dir="ltr">
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">كلمة المرور <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="password" name="password" id="password" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('password') border-red-500 @enderror" required>
                                <button type="button" class="toggle-password absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength mt-2 h-1 bg-secondary-200 rounded-full overflow-hidden">
                                <div class="strength-bar h-full w-0 transition-all"></div>
                            </div>
                            @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تأكيد كلمة المرور <span class="text-red-500">*</span></label>
                            <input type="password" name="password_confirmation" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" required>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Address -->
                <div class="form-section hidden" id="section2">
                    <div class="flex items-center gap-3 mb-6 pb-3 border-b border-secondary-200">
                        <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold">2</div>
                        <h6 class="font-bold text-secondary-800 dark:text-white text-lg">العنوان والموقع</h6>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">العنوان <span class="text-red-500">*</span></label>
                            <textarea name="address" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('address') border-red-500 @enderror" rows="3" required>{{ old('address') }}</textarea>
                            @error('address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">المنطقة</label>
                            @if(isset($defaultAreaId) && $defaultAreaId)
                                <input type="hidden" name="area_id" value="{{ $defaultAreaId }}">
                                <select class="w-full px-4 py-3 border border-secondary-300 rounded-xl bg-secondary-100" disabled>
                                    @foreach($areas ?? [] as $area)
                                        <option value="{{ $area->id }}" {{ $defaultAreaId == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                                    @endforeach
                                </select>
                            @else
                                <select name="area_id" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500">
                                    <option value="">اختر المنطقة</option>
                                    @foreach($areas ?? [] as $area)
                                        <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">خط العرض</label>
                            <input type="number" step="any" name="location_latitude" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('location_latitude', '15.3694') }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">خط الطول</label>
                            <input type="number" step="any" name="location_longitude" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('location_longitude', '44.1910') }}">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Identity -->
                <div class="form-section hidden" id="section3">
                    <div class="flex items-center gap-3 mb-6 pb-3 border-b border-secondary-200">
                        <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold">3</div>
                        <h6 class="font-bold text-secondary-800 dark:text-white text-lg">معلومات الهوية</h6>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">نوع الهوية <span class="text-red-500">*</span></label>
                            <select name="id_card_type" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('id_card_type') border-red-500 @enderror" required>
                                <option value="">اختر نوع الهوية</option>
                                <option value="هوية_وطنية" {{ old('id_card_type') == 'هوية_وطنية' ? 'selected' : '' }}>هوية وطنية</option>
                                <option value="جواز_سفر" {{ old('id_card_type') == 'جواز_سفر' ? 'selected' : '' }}>جواز سفر</option>
                                <option value="بطاقة_عائلية" {{ old('id_card_type') == 'بطاقة_عائلية' ? 'selected' : '' }}>بطاقة عائلية</option>
                            </select>
                            @error('id_card_type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">رقم الهوية <span class="text-red-500">*</span></label>
                            <input type="text" name="id_number" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('id_number') border-red-500 @enderror" value="{{ old('id_number') }}" required>
                            @error('id_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الإصدار <span class="text-red-500">*</span></label>
                            <input type="date" name="issue_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('issue_date') border-red-500 @enderror" value="{{ old('issue_date') }}" required>
                            @error('issue_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الانتهاء <span class="text-red-500">*</span></label>
                            <input type="date" name="expiry_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('expiry_date') border-red-500 @enderror" value="{{ old('expiry_date') }}" required>
                            @error('expiry_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">مكان الإصدار <span class="text-red-500">*</span></label>
                            <input type="text" name="place_of_issue" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('place_of_issue') border-red-500 @enderror" value="{{ old('place_of_issue') }}" required>
                            @error('place_of_issue')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">صورة الهوية</label>
                            <div class="file-upload relative">
                                <input type="file" name="id_image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*" onchange="previewImage(this, 'idImagePreview')">
                                <div class="border-2 border-dashed border-secondary-300 rounded-xl p-6 text-center hover:border-primary-500 transition-all">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-primary-500 mb-2"></i>
                                    <p class="text-secondary-600">اضغط لرفع صورة الهوية</p>
                                    <small class="text-secondary-400">صيغ JPG, PNG, GIF - حد أقصى 2MB</small>
                                </div>
                            </div>
                            <div id="idImagePreview" class="flex gap-2 mt-2 flex-wrap"></div>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Account -->
                <div class="form-section hidden" id="section4">
                    <div class="flex items-center gap-3 mb-6 pb-3 border-b border-secondary-200">
                        <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold">4</div>
                        <h6 class="font-bold text-secondary-800 dark:text-white text-lg">معلومات الحساب</h6>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الدور <span class="text-red-500">*</span></label>
                            <select name="role" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('role') border-red-500 @enderror" required>
                                <option value="">اختر الدور</option>
                                @if(Auth::user()->isAdmin())
                                    <option value="مدير" {{ old('role') == 'مدير' ? 'selected' : '' }}>مدير</option>
                                    <option value="دعم" {{ old('role') == 'دعم' ? 'selected' : '' }}>دعم</option>
                                @endif
                                <option value="مالك_محل" {{ old('role') == 'مالك_محل' ? 'selected' : '' }}>مالك محل</option>
                            </select>
                            @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        
                        <div id="owner_type_field" style="display: none;">
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">نوع المالك</label>
                            <select name="owner_type" class="w-full px-4 py-3 border border-secondary-300 rounded-xl">
                                <option value="">اختر النوع</option>
                                <option value="فرد" {{ old('owner_type') == 'فرد' ? 'selected' : '' }}>فرد</option>
                                <option value="شركة" {{ old('owner_type') == 'شركة' ? 'selected' : '' }}>شركة</option>
                            </select>
                        </div>
                        
                        <div class="flex items-center pt-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                                <span class="text-sm text-secondary-700">تفعيل الحساب مباشرة</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="flex justify-between gap-3 mt-8 pt-4 border-t border-secondary-200">
                    <button type="button" id="prevBtn" class="px-6 py-2.5 bg-secondary-200 text-secondary-700 rounded-xl hover:bg-secondary-300 transition-all hidden">
                        <i class="fas fa-arrow-right ml-2"></i> السابق
                    </button>
                    <div class="flex gap-3 mr-auto">
                        <button type="button" id="nextBtn" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all">
                            التالي <i class="fas fa-arrow-left mr-2"></i>
                        </button>
                        <button type="submit" id="submitBtn" class="px-6 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl transition-all hidden">
                            <i class="fas fa-save ml-2"></i> حفظ المستخدم
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 rounded-xl hover:bg-secondary-300 transition-all">
                            <i class="fas fa-times ml-2"></i> إلغاء
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Store Modal -->
<div id="storeModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-2xl mx-4">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">بيانات المحل</h5>
            <button onclick="closeStoreModal()" class="text-secondary-400 hover:text-secondary-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">اسم المحل</label>
                    <input type="text" name="store_name" class="w-full px-3 py-2 border border-secondary-300 rounded-lg" form="userForm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">نوع المحل</label>
                    <select name="store_type" class="w-full px-3 py-2 border border-secondary-300 rounded-lg" form="userForm">
                        <option value="تاجر">تاجر</option>
                        <option value="بقالة">بقالة</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">العنوان</label>
                    <input type="text" name="store_address" class="w-full px-3 py-2 border border-secondary-300 rounded-lg" form="userForm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">خط العرض</label>
                    <input type="number" step="any" name="store_latitude" class="w-full px-3 py-2 border border-secondary-300 rounded-lg" form="userForm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">خط الطول</label>
                    <input type="number" step="any" name="store_longitude" class="w-full px-3 py-2 border border-secondary-300 rounded-lg" form="userForm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">المنطقة</label>
                    @if(isset($defaultAreaId) && $defaultAreaId)
                        <input type="hidden" name="store_area_id" value="{{ $defaultAreaId }}" form="userForm">
                        <select class="w-full px-3 py-2 border border-secondary-300 rounded-lg bg-secondary-100" disabled>
                            @foreach($areas ?? [] as $area)
                                <option value="{{ $area->id }}" {{ $defaultAreaId == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                            @endforeach
                        </select>
                    @else
                        <select name="store_area_id" class="w-full px-3 py-2 border border-secondary-300 rounded-lg" form="userForm">
                            <option value="">اختر المنطقة</option>
                            @foreach($areas ?? [] as $area)
                                <option value="{{ $area->id }}">{{ $area->name }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
            </div>
        </div>
        <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex justify-end gap-3">
            <button onclick="closeStoreModal()" class="px-4 py-2 bg-secondary-200 rounded-lg">إغلاق</button>
            <button onclick="closeStoreModal()" class="px-4 py-2 bg-primary-500 text-white rounded-lg">حفظ وإغلاق</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentStep = 1;
const totalSteps = 4;

function showStep(step) {
    $('.form-section').addClass('hidden');
    $(`#section${step}`).removeClass('hidden');
    
    $('.step-item').each(function(i) {
        const stepNum = i + 1;
        if (stepNum <= step) {
            $(this).find('.step-circle').removeClass('bg-secondary-200 text-secondary-500').addClass('bg-primary-500 text-white');
            $(this).find('.step-label').removeClass('text-secondary-500').addClass('text-primary-600 font-semibold');
        } else {
            $(this).find('.step-circle').removeClass('bg-primary-500 text-white').addClass('bg-secondary-200 text-secondary-500');
            $(this).find('.step-label').removeClass('text-primary-600 font-semibold').addClass('text-secondary-500');
        }
    });
    
    $('#prevBtn').toggleClass('hidden', step === 1);
    $('#nextBtn').toggleClass('hidden', step === totalSteps);
    $('#submitBtn').toggleClass('hidden', step !== totalSteps);
    
    currentStep = step;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

$('#nextBtn').on('click', function() {
    if (currentStep < totalSteps) showStep(currentStep + 1);
});

$('#prevBtn').on('click', function() {
    if (currentStep > 1) showStep(currentStep - 1);
});

showStep(1);

// Password toggle
$('.toggle-password').on('click', function() {
    const input = $('#password');
    const icon = $(this).find('i');
    if (input.attr('type') === 'password') {
        input.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
        input.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
    }
});

// Password strength
$('#password').on('input', function() {
    const password = $(this).val();
    let strength = 0;
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]+/)) strength++;
    if (password.match(/[A-Z]+/)) strength++;
    if (password.match(/[0-9]+/)) strength++;
    if (password.match(/[$@#&!]+/)) strength++;
    
    $('.strength-bar').removeClass('bg-red-500 bg-yellow-500 bg-green-500');
    if (strength <= 2) $('.strength-bar').addClass('bg-red-500').css('width', '33%');
    else if (strength <= 4) $('.strength-bar').addClass('bg-yellow-500').css('width', '66%');
    else $('.strength-bar').addClass('bg-green-500').css('width', '100%');
});

// Role change handler
$('select[name="role"]').on('change', function() {
    if ($(this).val() == 'مالك_محل') {
        $('#owner_type_field').show();
    } else {
        $('#owner_type_field').hide();
    }
}).trigger('change');

function previewImage(input, previewId) {
    const preview = $(`#${previewId}`);
    preview.empty();
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.html(`<img src="${e.target.result}" class="w-20 h-20 object-cover rounded-lg border-2 border-primary-500">`);
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function closeStoreModal() {
    $('#storeModal').addClass('hidden');
}
</script>
@endpush
@endsection