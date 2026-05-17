@extends('admin.layouts.master')

@section('title', 'إضافة موظف دعم جديد')
@section('page-title', 'إضافة موظف دعم')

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
            <div class="step-label text-sm mt-2 text-secondary-500">معلومات الهوية</div>
            <div class="step-line absolute top-5 right-0 w-full h-0.5 bg-secondary-200 -z-0"></div>
        </div>
        <div class="step-item text-center flex-1 relative" data-step="3">
            <div class="step-circle w-10 h-10 mx-auto rounded-full bg-secondary-200 text-secondary-500 flex items-center justify-center font-bold relative z-10">3</div>
            <div class="step-label text-sm mt-2 text-secondary-500">المنطقة والعنوان</div>
            <div class="step-line absolute top-5 right-0 w-full h-0.5 bg-secondary-200 -z-0"></div>
        </div>
        <div class="step-item text-center flex-1 relative" data-step="4">
            <div class="step-circle w-10 h-10 mx-auto rounded-full bg-secondary-200 text-secondary-500 flex items-center justify-center font-bold relative z-10">4</div>
            <div class="step-label text-sm mt-2 text-secondary-500">الصلاحيات</div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-primary-50 to-primary-100 dark:from-primary-900 dark:to-primary-800">
            <h5 class="text-xl font-bold text-secondary-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-user-plus text-primary-500"></i>
                إضافة موظف دعم جديد
            </h5>
            <p class="text-secondary-500 text-sm mt-1">جميع الحقول المطلوبة موسومة بعلامة <span class="text-red-500">*</span></p>
        </div>

        <div class="p-6">
            <form action="{{ route('admin.support-teams.store') }}" method="POST" id="supportTeamForm" enctype="multipart/form-data">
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
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">اللقب <span class="text-red-500">*</span></label>
                            <input type="text" name="last_name" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('last_name') border-red-500 @enderror" value="{{ old('last_name') }}" required>
                            @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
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
                            <p class="text-secondary-400 text-xs mt-1">اختياري، يمكن تركه فارغاً</p>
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
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الجنس</label>
                            <select name="gender" class="w-full px-4 py-3 border border-secondary-300 rounded-xl">
                                <option value="ذكر" {{ old('gender') == 'ذكر' ? 'selected' : '' }}>ذكر</option>
                                <option value="أنثى" {{ old('gender') == 'أنثى' ? 'selected' : '' }}>أنثى</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الميلاد</label>
                            <input type="date" name="birth_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl @error('birth_date') border-red-500 @enderror" value="{{ old('birth_date') }}">
                            @error('birth_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الجنسية</label>
                            <input type="text" name="nationality" class="w-full px-4 py-3 border border-secondary-300 rounded-xl @error('nationality') border-red-500 @enderror" value="{{ old('nationality', 'يمني') }}">
                            @error('nationality')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <!-- Section 2: Identity Info -->
                <div class="form-section hidden" id="section2">
                    <div class="flex items-center gap-3 mb-6 pb-3 border-b border-secondary-200">
                        <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold">2</div>
                        <h6 class="font-bold text-secondary-800 dark:text-white text-lg">معلومات الهوية</h6>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">نوع الهوية</label>
                            <select name="id_card_type" class="w-full px-4 py-3 border border-secondary-300 rounded-xl">
                                <option value="هوية_وطنية" {{ old('id_card_type') == 'هوية_وطنية' ? 'selected' : '' }}>هوية وطنية</option>
                                <option value="جواز_سفر" {{ old('id_card_type') == 'جواز_سفر' ? 'selected' : '' }}>جواز سفر</option>
                                <option value="بطاقة_عائلية" {{ old('id_card_type') == 'بطاقة_عائلية' ? 'selected' : '' }}>بطاقة عائلية</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">رقم الهوية</label>
                            <input type="text" name="id_number" class="w-full px-4 py-3 border border-secondary-300 rounded-xl @error('id_number') border-red-500 @enderror" value="{{ old('id_number') }}">
                            @error('id_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الإصدار</label>
                            <input type="date" name="issue_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl @error('issue_date') border-red-500 @enderror" value="{{ old('issue_date') }}">
                            @error('issue_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الانتهاء</label>
                            <input type="date" name="expiry_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl @error('expiry_date') border-red-500 @enderror" value="{{ old('expiry_date') }}">
                            @error('expiry_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">مكان الإصدار</label>
                            <input type="text" name="place_of_issue" class="w-full px-4 py-3 border border-secondary-300 rounded-xl @error('place_of_issue') border-red-500 @enderror" value="{{ old('place_of_issue', 'صنعاء') }}">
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

                <!-- Section 3: Area and Address -->
                <div class="form-section hidden" id="section3">
                    <div class="flex items-center gap-3 mb-6 pb-3 border-b border-secondary-200">
                        <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold">3</div>
                        <h6 class="font-bold text-secondary-800 dark:text-white text-lg">المنطقة والعنوان</h6>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">المنطقة <span class="text-red-500">*</span></label>
                            <select name="area_id" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500" required>
                                <option value="">اختر المنطقة</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                                @endforeach
                            </select>
                            @error('area_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">العنوان التفصيلي</label>
                            <input type="text" name="address" class="w-full px-4 py-3 border border-secondary-300 rounded-xl @error('address') border-red-500 @enderror" value="{{ old('address') }}" placeholder="الشارع، الحي، رقم المبنى">
                            @error('address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    
                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-secondary-700 mb-2">تحديد الموقع على الخريطة (اختياري)</label>
                        <div id="map" class="w-full h-80 rounded-xl border border-secondary-300 overflow-hidden"></div>
                        <div class="grid grid-cols-2 gap-4 mt-3">
                            <input type="text" name="latitude" id="latitude" class="px-4 py-2 border border-secondary-300 rounded-lg bg-secondary-50" placeholder="خط العرض" readonly>
                            <input type="text" name="longitude" id="longitude" class="px-4 py-2 border border-secondary-300 rounded-lg bg-secondary-50" placeholder="خط الطول" readonly>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Permissions -->
                <div class="form-section hidden" id="section4">
                    <div class="flex items-center gap-3 mb-6 pb-3 border-b border-secondary-200">
                        <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold">4</div>
                        <h6 class="font-bold text-secondary-800 dark:text-white text-lg">الصلاحيات</h6>
                    </div>
                    
                    <div class="mb-5 p-4 bg-info-50 dark:bg-info-900/20 rounded-xl border-r-4 border-info-500">
                        <i class="fas fa-info-circle text-info-500 ml-2"></i>
                        اختر الأقسام التي يستطيع هذا الموظف إدارتها داخل منطقته المحددة.
                    </div>
                    
                    @php
                        $perms = [
                            'view_users' => ['label' => 'إدارة المستخدمين', 'icon' => 'users', 'color' => 'primary', 'desc' => 'عرض وإدارة المستخدمين في المنطقة'],
                            'view_stores' => ['label' => 'إدارة المحلات', 'icon' => 'store', 'color' => 'success', 'desc' => 'الموافقة على المحلات وإدارتها'],
                            'view_products' => ['label' => 'إدارة المنتجات', 'icon' => 'cube', 'color' => 'warning', 'desc' => 'الإشراف على المنتجات والتصنيفات'],
                            'view_orders' => ['label' => 'إدارة الطلبات', 'icon' => 'shopping-cart', 'color' => 'info', 'desc' => 'متابعة وتحديث حالات الطلبات'],
                            'manage_deliveries' => ['label' => 'إدارة التوصيل', 'icon' => 'truck', 'color' => 'danger', 'desc' => 'تخصيص وتتبع عمليات التوصيل'],
                            'view_reports' => ['label' => 'عرض التقارير', 'icon' => 'chart-bar', 'color' => 'secondary', 'desc' => 'الوصول إلى التقارير والإحصائيات'],
                            'approve_users' => ['label' => 'الموافقة على التسجيلات', 'icon' => 'user-check', 'color' => 'success', 'desc' => 'الموافقة على طلبات التسجيل الجديدة']
                        ];
                    @endphp
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($perms as $key => $perm)
                        <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-4 border border-secondary-200 hover:border-primary-500 transition-all">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="permissions[{{ $key }}]" value="1" class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500" {{ old('permissions.' . $key) ? 'checked' : '' }}>
                                <i class="fas fa-{{ $perm['icon'] }} text-{{ $perm['color'] }} w-5"></i>
                                <span class="font-semibold text-secondary-800 dark:text-white">{{ $perm['label'] }}</span>
                            </label>
                            <div class="text-xs text-secondary-500 mt-2 mr-7">{{ $perm['desc'] }}</div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-secondary-700 mb-2">صلاحيات إضافية</label>
                        <div class="flex flex-wrap gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="permissions[export_data]" value="1" class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                                <i class="fas fa-file-export text-info-500"></i> تصدير البيانات
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="permissions[import_data]" value="1" class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                                <i class="fas fa-file-import text-warning-500"></i> استيراد البيانات
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="permissions[manage_settings]" value="1" class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                                <i class="fas fa-cog text-secondary-500"></i> إدارة الإعدادات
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
                            <i class="fas fa-save ml-2"></i> حفظ الموظف
                        </button>
                        <a href="{{ route('admin.support-teams.index') }}" class="px-6 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 rounded-xl hover:bg-secondary-300 transition-all">
                            <i class="fas fa-times ml-2"></i> إلغاء
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
let currentStep = 1;
const totalSteps = 4;

function showStep(step) {
    $('.form-section').addClass('hidden');
    $(`#section${step}`).removeClass('hidden');
    
    $('.step-item').each(function(i) {
        const stepNum = i + 1;
        const $circle = $(this).find('.step-circle');
        const $label = $(this).find('.step-label');
        
        if (stepNum <= step) {
            $circle.removeClass('bg-secondary-200 text-secondary-500').addClass('bg-primary-500 text-white');
            $label.removeClass('text-secondary-500').addClass('text-primary-600 font-semibold');
        } else {
            $circle.removeClass('bg-primary-500 text-white').addClass('bg-secondary-200 text-secondary-500');
            $label.removeClass('text-primary-600 font-semibold').addClass('text-secondary-500');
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

// Map
if ($('#map').length) {
    const map = L.map('map').setView([15.3694, 44.1910], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    let marker = L.marker([15.3694, 44.1910], { draggable: true }).addTo(map);
    marker.on('dragend', function(e) {
        $('#latitude').val(e.target.getLatLng().lat.toFixed(6));
        $('#longitude').val(e.target.getLatLng().lng.toFixed(6));
    });
    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        $('#latitude').val(e.latlng.lat.toFixed(6));
        $('#longitude').val(e.latlng.lng.toFixed(6));
    });
}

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
</script>
@endpush
@endsection