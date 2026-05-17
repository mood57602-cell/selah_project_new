@extends('admin.layouts.master')

@section('title', 'تعديل مستخدم')
@section('page-title', 'تعديل بيانات المستخدم')

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.users.show', $user->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-eye"></i>
        عرض الملف الشخصي
    </a>
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
</div>
@endsection

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Profile Header -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg p-6 mb-6">
        <div class="flex flex-col sm:flex-row items-center gap-6">
            <div class="w-24 h-24 rounded-2xl flex items-center justify-center text-3xl font-bold text-white shadow-lg" style="background: linear-gradient(135deg, {{ rand_color() }}, {{ rand_color() }})">
                {{ strtoupper(substr($user->first_name, 0, 1)) }}{{ strtoupper(substr($user->last_name, 0, 1)) }}
            </div>
            <div class="flex-1 text-center sm:text-right">
                <h4 class="text-2xl font-bold text-secondary-800 dark:text-white">{{ $user->full_name }}</h4>
                <div class="flex flex-wrap gap-2 justify-center sm:justify-start mt-2">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm {{ $user->role == 'مدير' ? 'bg-rose-100 text-rose-700' : ($user->role == 'دعم' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700') }}">
                        <i class="fas {{ $user->role == 'مدير' ? 'fa-crown' : ($user->role == 'دعم' ? 'fa-headset' : 'fa-store') }}"></i>
                        @switch($user->role)
                            @case('مدير') مدير النظام @break
                            @case('دعم') فريق الدعم @break
                            @case('مالك_محل') مالك محل @break
                        @endswitch
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm {{ $user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        <span class="w-2 h-2 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        {{ $user->is_active ? 'نشط' : 'غير نشط' }}
                    </span>
                </div>
                <div class="flex flex-wrap gap-4 justify-center sm:justify-start mt-3 text-sm text-secondary-500">
                    <span><i class="fas fa-calendar-alt ml-1"></i> عضو منذ {{ $user->created_at->format('M Y') }}</span>
                    <span><i class="fas fa-store ml-1"></i> {{ $user->stores()->count() }} محل</span>
                    <span><i class="fas fa-file-alt ml-1"></i> {{ $user->uploadedDocuments()->count() }} مستند</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-amber-50 to-amber-100 dark:from-amber-900 dark:to-amber-800">
            <h5 class="text-xl font-bold text-secondary-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-edit text-amber-500"></i>
                تعديل بيانات المستخدم
            </h5>
            <p class="text-secondary-500 text-sm mt-1">قم بتحديث بيانات المستخدم مع الحفاظ على الدقة</p>
        </div>

        <div class="p-6">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" id="editUserForm">
                @csrf
                @method('PUT')

                <!-- Tab Navigation -->
                <div class="flex flex-wrap gap-1 border-b border-secondary-200 dark:border-secondary-700 mb-6">
                    <button type="button" class="form-tab px-5 py-2 rounded-t-lg font-semibold transition-all active bg-primary-500 text-white" data-tab="basic">
                        <i class="fas fa-user ml-2"></i> المعلومات الأساسية
                    </button>
                    <button type="button" class="form-tab px-5 py-2 rounded-t-lg font-semibold transition-all text-secondary-600 hover:bg-secondary-100" data-tab="address">
                        <i class="fas fa-map-marker-alt ml-2"></i> العنوان والموقع
                    </button>
                    <button type="button" class="form-tab px-5 py-2 rounded-t-lg font-semibold transition-all text-secondary-600 hover:bg-secondary-100" data-tab="identity">
                        <i class="fas fa-id-card ml-2"></i> معلومات الهوية
                    </button>
                    <button type="button" class="form-tab px-5 py-2 rounded-t-lg font-semibold transition-all text-secondary-600 hover:bg-secondary-100" data-tab="account">
                        <i class="fas fa-cog ml-2"></i> إعدادات الحساب
                    </button>
                </div>

                <!-- Tab 1: Basic Info -->
                <div class="form-tab-content active" id="tab-basic">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الاسم الأول <span class="text-red-500">*</span></label>
                            <input type="text" name="first_name" class="w-full px-4 py-3 border border-secondary-300 rounded-xl focus:ring-2 focus:ring-primary-500" value="{{ old('first_name', $user->first_name) }}" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">اسم الأب <span class="text-red-500">*</span></label>
                            <input type="text" name="father_name" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('father_name', $user->father_name) }}" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">اسم الجد</label>
                            <input type="text" name="grandfather_name" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('grandfather_name', $user->grandfather_name) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الاسم الأخير <span class="text-red-500">*</span></label>
                            <input type="text" name="last_name" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('last_name', $user->last_name) }}" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الجنس</label>
                            <select name="gender" class="w-full px-4 py-3 border border-secondary-300 rounded-xl">
                                <option value="ذكر" {{ old('gender', $user->gender) == 'ذكر' ? 'selected' : '' }}>ذكر</option>
                                <option value="أنثى" {{ old('gender', $user->gender) == 'أنثى' ? 'selected' : '' }}>أنثى</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الميلاد</label>
                            <input type="date" name="birth_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('birth_date', $user->birth_date->format('Y-m-d')) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الجنسية</label>
                            <input type="text" name="nationality" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('nationality', $user->nationality) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">رقم الهاتف <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('phone', $user->phone) }}" required dir="ltr">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">البريد الإلكتروني</label>
                            <input type="email" name="email" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('email', $user->email) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">كلمة المرور الجديدة</label>
                            <div class="relative">
                                <input type="password" name="password" id="password" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" placeholder="اتركها فارغة إذا لم ترد التغيير">
                                <button type="button" class="toggle-password absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <p class="text-secondary-400 text-xs mt-1">اتركها فارغة إذا لم ترد التغيير</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تأكيد كلمة المرور</label>
                            <input type="password" name="password_confirmation" class="w-full px-4 py-3 border border-secondary-300 rounded-xl">
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Address -->
                <div class="form-tab-content hidden" id="tab-address">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">العنوان <span class="text-red-500">*</span></label>
                            <textarea name="address" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" rows="3" required>{{ old('address', $user->address) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">خط العرض</label>
                            <input type="number" step="any" name="location_latitude" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('location_latitude', $user->location_latitude) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">خط الطول</label>
                            <input type="number" step="any" name="location_longitude" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('location_longitude', $user->location_longitude) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">المنطقة</label>
                            <select name="area_id" class="w-full px-4 py-3 border border-secondary-300 rounded-xl">
                                <option value="">اختر المنطقة</option>
                                @foreach($areas ?? [] as $area)
                                    <option value="{{ $area->id }}" {{ old('area_id', $user->area_id) == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    @if($user->location_latitude && $user->location_longitude)
                    <div class="mt-5">
                        <div id="locationMap" class="w-full h-64 rounded-xl border border-secondary-300"></div>
                    </div>
                    @endif
                </div>

                <!-- Tab 3: Identity -->
                <div class="form-tab-content hidden" id="tab-identity">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">نوع الهوية</label>
                            <select name="id_card_type" class="w-full px-4 py-3 border border-secondary-300 rounded-xl">
                                <option value="هوية_وطنية" {{ old('id_card_type', $user->id_card_type) == 'هوية_وطنية' ? 'selected' : '' }}>هوية وطنية</option>
                                <option value="جواز_سفر" {{ old('id_card_type', $user->id_card_type) == 'جواز_سفر' ? 'selected' : '' }}>جواز سفر</option>
                                <option value="بطاقة_عائلية" {{ old('id_card_type', $user->id_card_type) == 'بطاقة_عائلية' ? 'selected' : '' }}>بطاقة عائلية</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">رقم الهوية</label>
                            <input type="text" name="id_number" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('id_number', $user->id_number) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الإصدار</label>
                            <input type="date" name="issue_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('issue_date', $user->issue_date->format('Y-m-d')) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الانتهاء</label>
                            <input type="date" name="expiry_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('expiry_date', $user->expiry_date->format('Y-m-d')) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">مكان الإصدار</label>
                            <input type="text" name="place_of_issue" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('place_of_issue', $user->place_of_issue) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">صورة الهوية</label>
                            <div class="file-upload relative">
                                <input type="file" name="id_image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*" onchange="previewImage(this, 'idImagePreview')">
                                <div class="border-2 border-dashed border-secondary-300 rounded-xl p-4 text-center hover:border-primary-500 transition-all">
                                    <i class="fas fa-cloud-upload-alt text-2xl text-primary-500"></i>
                                    <p class="text-sm">تغيير صورة الهوية</p>
                                </div>
                            </div>
                            <div id="idImagePreview" class="mt-2">
                                @if($user->id_image)
                                    <img src="{{ asset('storage/' . $user->id_image) }}" class="w-20 h-20 object-cover rounded-lg border-2 border-primary-500">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 4: Account -->
                <div class="form-tab-content hidden" id="tab-account">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الدور <span class="text-red-500">*</span></label>
                            <select name="role" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" required>
                                <option value="مدير" {{ old('role', $user->role) == 'مدير' ? 'selected' : '' }}>مدير</option>
                                <option value="دعم" {{ old('role', $user->role) == 'دعم' ? 'selected' : '' }}>دعم</option>
                                <option value="مالك_محل" {{ old('role', $user->role) == 'مالك_محل' ? 'selected' : '' }}>مالك محل</option>
                            </select>
                        </div>
                        
                        <div id="ownerTypeField" style="{{ $user->role == 'مالك_محل' ? 'display:block' : 'display:none' }}">
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">نوع المالك</label>
                            <select name="owner_type" class="w-full px-4 py-3 border border-secondary-300 rounded-xl">
                                <option value="فرد" {{ old('owner_type', $user->owner_type) == 'فرد' ? 'selected' : '' }}>فرد</option>
                                <option value="شركة" {{ old('owner_type', $user->owner_type) == 'شركة' ? 'selected' : '' }}>شركة</option>
                            </select>
                        </div>
                        
                        <div class="flex items-center pt-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                                <span class="text-sm text-secondary-700">تفعيل الحساب</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-secondary-200">
                    <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all">
                        <i class="fas fa-save ml-2"></i> حفظ التغييرات
                    </button>
                    <a href="{{ route('admin.users.show', $user->id) }}" class="px-6 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all">
                        <i class="fas fa-eye ml-2"></i> معاينة
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 bg-secondary-200 text-secondary-700 rounded-xl hover:bg-secondary-300 transition-all">
                        <i class="fas fa-times ml-2"></i> إلغاء
                    </a>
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
$(document).ready(function() {
    // Tab switching
    $('.form-tab').on('click', function() {
        const tabId = $(this).data('tab');
        $('.form-tab').removeClass('active bg-primary-500 text-white').addClass('text-secondary-600');
        $(this).addClass('active bg-primary-500 text-white');
        $('.form-tab-content').addClass('hidden');
        $(`#tab-${tabId}`).removeClass('hidden');
    });
    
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
    
    // Role change handler
    $('select[name="role"]').on('change', function() {
        $('#ownerTypeField').toggle($(this).val() === 'مالك_محل');
    });
    
    // Initialize map
    @if($user->location_latitude && $user->location_longitude)
    if (document.getElementById('locationMap')) {
        var map = L.map('locationMap').setView([{{ $user->location_latitude }}, {{ $user->location_longitude }}], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        var marker = L.marker([{{ $user->location_latitude }}, {{ $user->location_longitude }}], { draggable: true }).addTo(map);
        marker.on('dragend', function(e) {
            $('input[name="location_latitude"]').val(e.target.getLatLng().lat.toFixed(6));
            $('input[name="location_longitude"]').val(e.target.getLatLng().lng.toFixed(6));
        });
        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            $('input[name="location_latitude"]').val(e.latlng.lat.toFixed(6));
            $('input[name="location_longitude"]').val(e.latlng.lng.toFixed(6));
        });
    }
    @endif
});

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

function rand_color() {
    const colors = ['#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316', '#f59e0b', '#10b981', '#06b6d4', '#3b82f6'];
    return colors[Math.floor(Math.random() * colors.length)];
}
</script>
@endpush
@endsection