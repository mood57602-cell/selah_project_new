@extends('admin.layouts.master')

@section('title', 'أجهزة المستخدم')
@section('page-title', 'أجهزة: ' . $user->full_name)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.users.show', $user->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للصفحة الشخصية
    </a>
</div>
@endsection

@section('content')
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
        <h5 class="font-bold text-white flex items-center gap-2">
            <i class="fas fa-mobile-alt"></i>
            الأجهزة المسجلة
        </h5>
        <p class="text-white/80 text-sm mt-1">إدارة الأجهزة التي سجل بها المستخدم الدخول</p>
    </div>
    
    @if(session('success'))
        <div class="m-4 p-3 bg-emerald-100 dark:bg-emerald-900/30 border-r-4 border-emerald-500 text-emerald-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-6">
        @forelse($user->devices as $device)
        <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-5 hover:shadow-lg transition-all duration-300">
            <div class="flex gap-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary-500 to-primary-600 flex items-center justify-center text-white text-2xl">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="flex-1">
                    <div class="flex flex-wrap justify-between items-start gap-2">
                        <h5 class="font-semibold text-secondary-800 dark:text-white">معرف الجهاز</h5>
                    </div>
                    <code class="text-sm font-mono text-secondary-600 dark:text-secondary-400 break-all">{{ $device->device_id }}</code>
                    
                    @if($device->device_name)
                    <p class="text-sm mt-2">
                        <span class="text-secondary-500">اسم الجهاز:</span>
                        <span class="text-secondary-700 dark:text-secondary-300">{{ $device->device_name }}</span>
                    </p>
                    @endif
                    
                    <p class="text-sm mt-1">
                        <span class="text-secondary-500">الحالة:</span>
                        @if($device->is_approved)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700 mr-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> موافق
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs bg-amber-100 text-amber-700 mr-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> في انتظار الموافقة
                            </span>
                        @endif
                    </p>
                    
                    <p class="text-sm">
                        <span class="text-secondary-500">آخر دخول:</span>
                        <span class="text-secondary-700 dark:text-secondary-300">{{ $device->last_login_at ? $device->last_login_at->format('Y-m-d H:i:s') : '—' }}</span>
                    </p>
                    
                    @if($device->approved_by)
                    <p class="text-xs text-secondary-500 mt-1">
                        تمت الموافقة بواسطة: {{ $device->approvedBy->full_name ?? '—' }}<br>
                        <small>{{ $device->approved_at ? $device->approved_at->format('Y-m-d H:i:s') : '—' }}</small>
                    </p>
                    @endif
                    
                    <div class="mt-4 flex gap-2">
                        @if(!$device->is_approved)
                            <button onclick="approveDevice({{ $device->id }})" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm rounded-lg transition-all flex items-center gap-2">
                                <i class="fas fa-check"></i>
                                موافقة
                            </button>
                        @else
                            <button onclick="blockDevice({{ $device->id }})" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm rounded-lg transition-all flex items-center gap-2">
                                <i class="fas fa-ban"></i>
                                حظر
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-2 text-center py-12">
            <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-mobile-alt text-3xl text-secondary-400"></i>
            </div>
            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد أجهزة مسجلة</h5>
            <p class="text-secondary-500 text-sm mt-1">لم يسجل هذا المستخدم الدخول من أي جهاز بعد</p>
        </div>
        @endforelse
    </div>
    
    @if($user->devices->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700">
        {{ $user->devices->links() }}
    </div>
    @endif
</div>

<!-- Forms -->
<form id="approve-device-form" method="POST" class="hidden">
    @csrf
</form>
<form id="block-device-form" method="POST" class="hidden">
    @csrf
</form>

<script>
function approveDevice(deviceId) {
    confirmDialog('تأكيد الموافقة', 'هل أنت متأكد من الموافقة على هذا الجهاز؟').then((result) => {
        if (result.isConfirmed) {
            $('#approve-device-form').attr('action', '{{ url("admin/users/devices") }}/' + deviceId + '/approve');
            $('#approve-device-form').submit();
        }
    });
}

function blockDevice(deviceId) {
    confirmDialog('تأكيد الحظر', 'هل أنت متأكد من حظر هذا الجهاز؟').then((result) => {
        if (result.isConfirmed) {
            $('#block-device-form').attr('action', '{{ url("admin/users/devices") }}/' + deviceId + '/block');
            $('#block-device-form').submit();
        }
    });
}
</script>
@endsection