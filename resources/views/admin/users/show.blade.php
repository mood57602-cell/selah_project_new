@extends('admin.layouts.master')

@section('title', 'تفاصيل المستخدم')
@section('page-title', 'تفاصيل المستخدم')

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.users.edit', $user->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-edit"></i>
        تعديل البيانات
    </a>
    <div class="relative">
        <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 border border-primary-500 text-primary-600 hover:bg-primary-50 rounded-xl transition-all" data-dropdown-toggle="user-dropdown">
            <i class="fas fa-ellipsis-v"></i>
        </button>
        <div class="absolute left-0 mt-2 w-48 bg-white dark:bg-secondary-800 rounded-xl shadow-lg border border-secondary-200 z-50 hidden" id="user-dropdown">
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-100">
                <i class="fas fa-arrow-right"></i> العودة للقائمة
            </a>
            <div class="border-t border-secondary-200 my-1"></div>
            <a href="#" onclick="confirmDelete({{ $user->id }})" class="flex items-center gap-2 px-4 py-2 text-rose-600 hover:bg-rose-50">
                <i class="fas fa-trash-alt"></i> حذف المستخدم
            </a>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column - Profile & Personal Info -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Profile Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="h-32 bg-gradient-to-r from-primary-500 to-primary-600"></div>
            <div class="px-6 pb-6 relative">
                <div class="w-28 h-28 rounded-2xl flex items-center justify-center text-3xl font-bold text-white shadow-lg absolute -top-14 left-1/2 transform -translate-x-1/2" style="background: linear-gradient(135deg, {{ rand_color() }}, {{ rand_color() }})">
                    {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                </div>
                <div class="mt-16 text-center">
                    <h3 class="text-xl font-bold text-secondary-800 dark:text-white">{{ $user->full_name }}</h3>
                    <div class="flex flex-wrap gap-2 justify-center mt-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs {{ $user->role == 'مدير' ? 'bg-rose-100 text-rose-700' : ($user->role == 'دعم' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700') }}">
                            <i class="fas {{ $user->role == 'مدير' ? 'fa-crown' : ($user->role == 'دعم' ? 'fa-headset' : 'fa-store') }}"></i>
                            @switch($user->role)
                                @case('مدير') مدير النظام @break
                                @case('دعم') فريق الدعم @break
                                @case('مالك_محل') مالك محل @break
                            @endswitch
                        </span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs {{ $user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            <span class="w-2 h-2 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            {{ $user->is_active ? 'نشط' : 'غير نشط' }}
                        </span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs {{ $user->registration_status == 'موافق' ? 'bg-emerald-100 text-emerald-700' : ($user->registration_status == 'مرفوض' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                            @switch($user->registration_status)
                                @case('موافق') <i class="fas fa-check-circle"></i> موافق @break
                                @case('قيد_المراجعة') <i class="fas fa-clock"></i> قيد المراجعة @break
                                @case('مرفوض') <i class="fas fa-times-circle"></i> مرفوض @break
                                @default <i class="fas fa-file-alt"></i> بانتظار الوثائق
                            @endswitch
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-3 justify-center mt-4 text-sm text-secondary-500">
                        <span><i class="fas fa-calendar-alt ml-1"></i> عضو منذ {{ $user->created_at->format('M Y') }}</span>
                        <span><i class="fas fa-store ml-1"></i> {{ $stats['stores_count'] }} محل</span>
                        <span><i class="fas fa-file-alt ml-1"></i> {{ $stats['documents_count'] }} مستند</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Personal Info Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-user-circle"></i>
                    المعلومات الشخصية
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">رقم الهاتف</span>
                    <span class="font-mono" dir="ltr">{{ $user->phone }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">البريد الإلكتروني</span>
                    <span>{{ $user->email ?? '—' }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">الجنس</span>
                    <span>{{ $user->gender }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">تاريخ الميلاد</span>
                    <span>{{ $user->birth_date->format('Y/m/d') }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">الجنسية</span>
                    <span>{{ $user->nationality }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">العنوان</span>
                    <span class="text-left">{{ $user->address }}</span>
                </div>
                @if($user->area)
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">المنطقة</span>
                    <span>{{ $user->area->name }}</span>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Identity Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-id-card"></i>
                    معلومات الهوية
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">نوع الهوية</span>
                    <span>{{ $user->id_card_type }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">رقم الهوية</span>
                    <span>{{ $user->id_number }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">تاريخ الإصدار</span>
                    <span>{{ $user->issue_date->format('Y/m/d') }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                    <span class="text-secondary-500">تاريخ الانتهاء</span>
                    <span class="{{ $user->expiry_date->isPast() ? 'text-rose-600' : '' }}">{{ $user->expiry_date->format('Y/m/d') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">مكان الإصدار</span>
                    <span>{{ $user->place_of_issue }}</span>
                </div>
            </div>
        </div>
        
        <!-- Location Map -->
        @if($user->location_latitude && $user->location_longitude)
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-map-marked-alt"></i>
                    الموقع الجغرافي
                </h5>
            </div>
            <div id="userLocationMap" class="w-full h-64"></div>
        </div>
        @endif
    </div>
    
    <!-- Right Column - Documents & Devices & Stores -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Documents Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600 flex justify-between items-center">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-file-alt"></i>
                    المستندات
                </h5>
                <a href="{{ route('admin.users.documents', $user->id) }}" class="text-white text-sm hover:underline flex items-center gap-1">
                    عرض الكل
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
            </div>
            <div class="divide-y divide-secondary-100">
                @forelse($user->uploadedDocuments->take(5) as $document)
                <div class="p-4 hover:bg-secondary-50 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg {{ $document->verification_status == 'موافق' ? 'bg-emerald-100' : ($document->verification_status == 'مرفوض' ? 'bg-rose-100' : 'bg-amber-100') }} flex items-center justify-center">
                            <i class="fas {{ $document->verification_status == 'موافق' ? 'fa-check-circle text-emerald-600' : ($document->verification_status == 'مرفوض' ? 'fa-times-circle text-rose-600' : 'fa-clock text-amber-600') }}"></i>
                        </div>
                        <div class="flex-1">
                            <h6 class="font-semibold text-secondary-800">{{ $document->document_name }}</h6>
                            <p class="text-sm text-secondary-500">{{ $document->document_number }}</p>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="showImage('{{ $document->image_url }}')" class="w-8 h-8 rounded-lg bg-info-100 text-info-600 hover:bg-info-500 hover:text-white transition-all">
                                <i class="fas fa-eye text-sm"></i>
                            </button>
                            <a href="{{ $document->image_url }}" download class="w-8 h-8 rounded-lg bg-secondary-100 text-secondary-600 hover:bg-secondary-500 hover:text-white transition-all">
                                <i class="fas fa-download text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center">
                    <div class="w-16 h-16 mx-auto bg-secondary-100 rounded-full flex items-center justify-center mb-3">
                        <i class="fas fa-file-upload text-2xl text-secondary-400"></i>
                    </div>
                    <p class="text-secondary-500">لا توجد مستندات مرفوعة</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- Devices Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600 flex justify-between items-center">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-mobile-alt"></i>
                    الأجهزة المسجلة
                </h5>
                <a href="{{ route('admin.users.devices', $user->id) }}" class="text-white text-sm hover:underline flex items-center gap-1">
                    عرض الكل
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
            </div>
            <div class="divide-y divide-secondary-100">
                @forelse($user->devices->take(5) as $device)
                <div class="p-4 hover:bg-secondary-50 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg bg-secondary-100 flex items-center justify-center">
                            <i class="fas fa-mobile-alt text-secondary-500"></i>
                        </div>
                        <div class="flex-1">
                            <h6 class="font-semibold text-secondary-800 font-mono text-sm">{{ $device->device_id }}</h6>
                            <p class="text-sm text-secondary-500">{{ $device->device_name ?? 'جهاز غير معروف' }}</p>
                        </div>
                        <div>
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $device->is_approved ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $device->is_approved ? 'موافق' : 'في انتظار' }}
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center">
                    <div class="w-16 h-16 mx-auto bg-secondary-100 rounded-full flex items-center justify-center mb-3">
                        <i class="fas fa-mobile-alt text-2xl text-secondary-400"></i>
                    </div>
                    <p class="text-secondary-500">لا توجد أجهزة مسجلة</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- Stores Card -->
        @if($user->role == 'مالك_محل' && $user->stores->count() > 0)
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-store"></i>
                    المحلات التابعة
                </h5>
            </div>
            <div class="divide-y divide-secondary-100">
                @foreach($user->stores as $store)
                <div class="p-4 hover:bg-secondary-50 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                            <i class="fas fa-store text-emerald-600"></i>
                        </div>
                        <div class="flex-1">
                            <h6 class="font-semibold text-secondary-800">{{ $store->store_name }}</h6>
                            <p class="text-sm text-secondary-500">{{ $store->store_type == 'تاجر' ? 'تاجر' : 'بقالة' }} - {{ $store->area->name ?? '—' }}</p>
                        </div>
                        <div>
                            <a href="{{ route('admin.stores.show', $store->id) }}" class="text-primary-600 hover:text-primary-700">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl mx-4">
        <div class="p-4 border-b flex justify-between items-center">
            <h5 class="font-bold">عرض المستند</h5>
            <button onclick="closeImageModal()" class="text-secondary-400 hover:text-secondary-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-4 text-center">
            <img src="" id="modalImage" class="max-w-full max-h-[500px] mx-auto">
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-sm mx-4 text-center p-6">
        <div class="w-16 h-16 mx-auto bg-rose-100 rounded-full flex items-center justify-center mb-4">
            <i class="fas fa-exclamation-triangle text-rose-500 text-2xl"></i>
        </div>
        <h5 class="font-bold text-lg mb-2">تأكيد الحذف</h5>
        <p class="text-secondary-500 mb-6">هل أنت متأكد من حذف هذا المستخدم؟ لا يمكن التراجع عن هذا الإجراء.</p>
        <div class="flex gap-3 justify-center">
            <button onclick="closeDeleteModal()" class="px-4 py-2 bg-secondary-200 rounded-lg">إلغاء</button>
            <button id="confirmDeleteBtn" class="px-4 py-2 bg-rose-500 text-white rounded-lg">حذف</button>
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
    // Dropdown
    $('[data-dropdown-toggle]').on('click', function() {
        const dropdownId = $(this).data('dropdown-toggle');
        $(`#${dropdownId}`).toggleClass('hidden');
    });
    $(document).on('click', function(e) {
        if (!$(e.target).closest('[data-dropdown-toggle]').length && !$(e.target).closest('[id$="-dropdown"]').length) {
            $('[id$="-dropdown"]').addClass('hidden');
        }
    });
    
    // Map
    @if($user->location_latitude && $user->location_longitude)
    if (document.getElementById('userLocationMap')) {
        var map = L.map('userLocationMap').setView([{{ $user->location_latitude }}, {{ $user->location_longitude }}], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        L.marker([{{ $user->location_latitude }}, {{ $user->location_longitude }}]).addTo(map).bindPopup('موقع المستخدم');
    }
    @endif
});

function showImage(url) {
    $('#modalImage').attr('src', url);
    $('#imageModal').removeClass('hidden');
}

function closeImageModal() {
    $('#imageModal').addClass('hidden');
}

let currentUserId = {{ $user->id }};

function confirmDelete(userId) {
    currentUserId = userId;
    $('#deleteModal').removeClass('hidden');
}

function closeDeleteModal() {
    $('#deleteModal').addClass('hidden');
}

$('#confirmDeleteBtn').on('click', function() {
    $('#delete-form').attr('action', '/admin/users/' + currentUserId).submit();
});

function rand_color() {
    const colors = ['#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316', '#f59e0b', '#10b981', '#06b6d4', '#3b82f6'];
    return colors[Math.floor(Math.random() * colors.length)];
}
</script>
@endpush

<form id="delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endsection