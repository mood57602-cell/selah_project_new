@extends('admin.layouts.master')

@section('title', 'تعديل موظف دعم')
@section('page-title', 'تعديل بيانات موظف الدعم')

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.support-teams.show', $team->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-eye"></i>
        عرض التفاصيل
    </a>
    <a href="{{ route('admin.support-teams.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 rounded-xl hover:bg-secondary-300 transition-all">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
</div>
@endsection

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Profile Header -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden mb-6">
        <div class="h-32 bg-gradient-to-r from-primary-500 to-primary-600 relative">
            <div class="absolute -bottom-12 right-6">
                <div class="w-24 h-24 rounded-2xl flex items-center justify-center text-3xl font-bold text-white shadow-lg" style="background: linear-gradient(135deg, {{ rand_color() }}, {{ rand_color() }})">
                    {{ strtoupper(substr(optional($team->user)->full_name ?? 'U', 0, 1)) }}
                </div>
            </div>
        </div>
        <div class="pt-16 pb-6 px-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-secondary-800 dark:text-white">{{ optional($team->user)->full_name }}</h3>
                    <div class="flex flex-wrap gap-2 mt-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm bg-primary-100 text-primary-700">
                            <i class="fas fa-headset"></i> موظف دعم
                        </span>
                        @if(optional($team->user)->is_active)
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm bg-emerald-100 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> نشط
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm bg-rose-100 text-rose-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> غير نشط
                            </span>
                        @endif
                    </div>
                </div>
                <button id="toggleStatus" class="px-5 py-2.5 {{ optional($team->user)->is_active ? 'bg-amber-500 hover:bg-amber-600' : 'bg-emerald-500 hover:bg-emerald-600' }} text-white rounded-xl transition-all duration-300">
                    <i class="fas {{ optional($team->user)->is_active ? 'fa-pause' : 'fa-play' }} ml-2"></i>
                    {{ optional($team->user)->is_active ? 'تعطيل' : 'تفعيل' }}
                </button>
            </div>
            <div class="flex flex-wrap gap-4 mt-4 text-sm text-secondary-500">
                <span><i class="fas fa-calendar-alt ml-1"></i> آخر نشاط: {{ optional($team->user)->updated_at ? $team->user->updated_at->diffForHumans() : '—' }}</span>
                <span><i class="fas fa-calendar-plus ml-1"></i> تاريخ الإنضمام: {{ optional($team->user)->created_at ? $team->user->created_at->format('Y/m/d') : '—' }}</span>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-amber-50 to-amber-100 dark:from-amber-900 dark:to-amber-800">
            <h5 class="text-xl font-bold text-secondary-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-edit text-amber-500"></i>
                تعديل بيانات الموظف
            </h5>
            <p class="text-secondary-500 text-sm mt-1">قم بتحديث بيانات موظف الدعم مع الحفاظ على الدقة</p>
        </div>

        <div class="p-6">
            <form action="{{ route('admin.support-teams.update', $team->id) }}" method="POST" id="editSupportForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Tab Navigation -->
                <div class="flex flex-wrap gap-1 border-b border-secondary-200 dark:border-secondary-700 mb-6">
                    <button type="button" class="form-tab px-5 py-2 rounded-t-lg font-semibold transition-all active bg-primary-500 text-white" data-tab="identity">
                        <i class="fas fa-id-card ml-2"></i> معلومات الهوية
                    </button>
                    <button type="button" class="form-tab px-5 py-2 rounded-t-lg font-semibold transition-all text-secondary-600 hover:bg-secondary-100" data-tab="address">
                        <i class="fas fa-map-marker-alt ml-2"></i> المنطقة والعنوان
                    </button>
                    <button type="button" class="form-tab px-5 py-2 rounded-t-lg font-semibold transition-all text-secondary-600 hover:bg-secondary-100" data-tab="permissions">
                        <i class="fas fa-shield-alt ml-2"></i> الصلاحيات
                    </button>
                </div>

                <!-- Tab 1: Identity -->
                <div class="form-tab-content active" id="tab-identity">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الجنس</label>
                            <select name="gender" class="w-full px-4 py-3 border border-secondary-300 rounded-xl">
                                <option value="ذكر" {{ optional($team->user)->gender == 'ذكر' ? 'selected' : '' }}>ذكر</option>
                                <option value="أنثى" {{ optional($team->user)->gender == 'أنثى' ? 'selected' : '' }}>أنثى</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الميلاد</label>
                            <input type="date" name="birth_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ optional($team->user)->birth_date?->format('Y-m-d') }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">الجنسية</label>
                            <input type="text" name="nationality" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('nationality', optional($team->user)->nationality) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">نوع الهوية</label>
                            <select name="id_card_type" class="w-full px-4 py-3 border border-secondary-300 rounded-xl">
                                <option value="هوية_وطنية" {{ optional($team->user)->id_card_type == 'هوية_وطنية' ? 'selected' : '' }}>هوية وطنية</option>
                                <option value="جواز_سفر" {{ optional($team->user)->id_card_type == 'جواز_سفر' ? 'selected' : '' }}>جواز سفر</option>
                                <option value="بطاقة_عائلية" {{ optional($team->user)->id_card_type == 'بطاقة_عائلية' ? 'selected' : '' }}>بطاقة عائلية</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">رقم الهوية</label>
                            <input type="text" name="id_number" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('id_number', optional($team->user)->id_number) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الإصدار</label>
                            <input type="date" name="issue_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ optional($team->user)->issue_date?->format('Y-m-d') }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الانتهاء</label>
                            <input type="date" name="expiry_date" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ optional($team->user)->expiry_date?->format('Y-m-d') }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">مكان الإصدار</label>
                            <input type="text" name="place_of_issue" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('place_of_issue', optional($team->user)->place_of_issue) }}">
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
                                @if(optional($team->user)->id_image)
                                    <img src="{{ asset('storage/' . $team->user->id_image) }}" class="w-20 h-20 object-cover rounded-lg border-2 border-primary-500">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Address -->
                <div class="form-tab-content hidden" id="tab-address">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">المنطقة <span class="text-red-500">*</span></label>
                            <select name="area_id" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" required>
                                <option value="">اختر المنطقة</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}" {{ $team->area_id == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 mb-2">العنوان التفصيلي</label>
                            <input type="text" name="address" class="w-full px-4 py-3 border border-secondary-300 rounded-xl" value="{{ old('address', optional($team->user)->address) }}" placeholder="الشارع، الحي، رقم المبنى">
                        </div>
                    </div>
                    
                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-secondary-700 mb-2">تحديد الموقع على الخريطة</label>
                        <div id="map" class="w-full h-80 rounded-xl border border-secondary-300 overflow-hidden"></div>
                        <div class="grid grid-cols-2 gap-4 mt-3">
                            <input type="text" name="latitude" id="latitude" class="px-4 py-2 border border-secondary-300 rounded-lg bg-secondary-50" value="{{ old('latitude', optional($team->user)->latitude) }}" readonly>
                            <input type="text" name="longitude" id="longitude" class="px-4 py-2 border border-secondary-300 rounded-lg bg-secondary-50" value="{{ old('longitude', optional($team->user)->longitude) }}" readonly>
                        </div>
                    </div>
                </div>

                <!-- Tab 3: Permissions -->
                <div class="form-tab-content hidden" id="tab-permissions">
                    @php
                        $currentPerms = [];
                        $permPath = storage_path('app/support-permissions/' . optional($team->user)->id . '.json');
                        if (file_exists($permPath)) {
                            $currentPerms = json_decode(file_get_contents($permPath), true) ?? [];
                        }
                        $currentPermsCount = count(array_filter($currentPerms));
                    @endphp
                    
                    <div class="mb-5 p-4 bg-info-50 dark:bg-info-900/20 rounded-xl border-r-4 border-info-500">
                        <i class="fas fa-info-circle text-info-500 ml-2"></i>
                        الصلاحيات الحالية: <strong>{{ $currentPermsCount }}</strong> صلاحية مفعلة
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
                        <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-4 border {{ !empty($currentPerms[$key]) ? 'border-primary-500' : 'border-secondary-200' }} hover:border-primary-500 transition-all">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="permissions[{{ $key }}]" value="1" class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500" {{ !empty($currentPerms[$key]) ? 'checked' : '' }}>
                                <i class="fas fa-{{ $perm['icon'] }} text-{{ $perm['color'] }} w-5"></i>
                                <span class="font-semibold text-secondary-800 dark:text-white">{{ $perm['label'] }}</span>
                            </label>
                            <div class="text-xs text-secondary-500 mt-2 mr-7">{{ $perm['desc'] }}</div>
                            @if(!empty($currentPerms[$key]))
                                <div class="mt-2 text-xs text-emerald-600"><i class="fas fa-check-circle"></i> مفعلة حالياً</div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-secondary-700 mb-2">صلاحيات متقدمة</label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-4">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="permissions[export_data]" value="1" class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500" {{ !empty($currentPerms['export_data']) ? 'checked' : '' }}>
                                    <i class="fas fa-file-export text-info-500"></i> تصدير البيانات
                                </label>
                                <small class="text-secondary-500 text-xs">السماح بتصدير التقارير والجداول</small>
                            </div>
                            <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-4">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="permissions[import_data]" value="1" class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500" {{ !empty($currentPerms['import_data']) ? 'checked' : '' }}>
                                    <i class="fas fa-file-import text-warning-500"></i> استيراد البيانات
                                </label>
                                <small class="text-secondary-500 text-xs">السماح باستيراد البيانات من ملفات</small>
                            </div>
                            <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-4">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="permissions[manage_settings]" value="1" class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500" {{ !empty($currentPerms['manage_settings']) ? 'checked' : '' }}>
                                    <i class="fas fa-cog text-secondary-500"></i> إدارة الإعدادات
                                </label>
                                <small class="text-secondary-500 text-xs">تعديل إعدادات النظام الأساسية</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-secondary-200">
                    <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all">
                        <i class="fas fa-save ml-2"></i> حفظ التغييرات
                    </button>
                    <a href="{{ route('admin.support-teams.show', $team->id) }}" class="px-6 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all">
                        <i class="fas fa-eye ml-2"></i> عرض
                    </a>
                    <a href="{{ route('admin.support-teams.index') }}" class="px-6 py-2.5 bg-secondary-200 text-secondary-700 rounded-xl hover:bg-secondary-300 transition-all">
                        <i class="fas fa-times ml-2"></i> إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Status Modal -->
<div id="statusModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-sm mx-4 text-center p-6">
        <div class="w-16 h-16 mx-auto bg-amber-100 rounded-full flex items-center justify-center mb-4">
            <i class="fas fa-exclamation-triangle text-amber-500 text-2xl"></i>
        </div>
        <h5 class="font-bold text-lg mb-2">تأكيد تغيير الحالة</h5>
        <p class="text-secondary-500 mb-4">هل أنت متأكد من {{ optional($team->user)->is_active ? 'تعطيل' : 'تفعيل' }} هذا الموظف؟</p>
        <p class="text-sm text-secondary-400 mb-6">{{ optional($team->user)->is_active ? 'لن يتمكن الموظف من الدخول للنظام بعد التعطيل' : 'سيتمكن الموظف من الدخول للنظام بعد التفعيل' }}</p>
        <div class="flex gap-3 justify-center">
            <button onclick="closeStatusModal()" class="px-4 py-2 bg-secondary-200 rounded-lg hover:bg-secondary-300 transition-all">إلغاء</button>
            <form action="{{ route('admin.support-teams.toggle-status', $team->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 {{ optional($team->user)->is_active ? 'bg-amber-500 hover:bg-amber-600' : 'bg-emerald-500 hover:bg-emerald-600' }} text-white rounded-lg transition-all">
                    {{ optional($team->user)->is_active ? 'تعطيل' : 'تفعيل' }}
                </button>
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
    
    // Toggle status modal
    $('#toggleStatus').on('click', function() {
        $('#statusModal').removeClass('hidden');
    });
    
    // Map
    const lat = parseFloat($('#latitude').val()) || 15.3694;
    const lng = parseFloat($('#longitude').val()) || 44.1910;
    if ($('#map').length && lat && lng) {
        const map = L.map('map').setView([lat, lng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        const marker = L.marker([lat, lng], { draggable: true }).addTo(map);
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

function closeStatusModal() {
    $('#statusModal').addClass('hidden');
}

$('#statusModal').on('click', function(e) {
    if (e.target === this) closeStatusModal();
});

function rand_color() {
    const colors = ['#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316', '#f59e0b', '#10b981', '#06b6d4', '#3b82f6'];
    return colors[Math.floor(Math.random() * colors.length)];
}
</script>
@endpush
@endsection