@extends('admin.layouts.master')

@section('title', 'تفاصيل محاولة الجهاز')
@section('page-title', 'تفاصيل محاولة تحقق الجهاز')

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.device-verification-attempts.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
</div>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-info-circle"></i>
                تفاصيل محاولة التحقق
            </h5>
        </div>
        
        <div class="p-6">
            <div class="space-y-4">
                <!-- User -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">المستخدم</span>
                    <a href="{{ route('admin.users.show', $item->user_id) }}" class="flex items-center gap-2 text-primary-600 hover:text-primary-700">
                        <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center text-xs font-bold">
                            {{ substr(optional($item->user)->full_name ?? 'U', 0, 1) }}
                        </div>
                        <span>{{ optional($item->user)->full_name ?? '—' }}</span>
                    </a>
                </div>
                
                <!-- Device ID -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">معرف الجهاز</span>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-microchip text-secondary-400"></i>
                        <code class="text-secondary-800 dark:text-white font-mono text-sm">{{ $item->device_id }}</code>
                    </div>
                </div>
                
                <!-- Device Name -->
                @if($item->device_name)
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">اسم الجهاز</span>
                    <span class="text-secondary-800">{{ $item->device_name }}</span>
                </div>
                @endif
                
                <!-- Code -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">رمز التحقق</span>
                    <code class="px-3 py-1 bg-secondary-100 dark:bg-secondary-700 rounded-lg text-xl font-mono font-bold text-primary-600">{{ $item->verification_code }}</code>
                </div>
                
                <!-- Status -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">الحالة</span>
                    <div>
                        @php
                            $deviceStatusClasses = [
                                'pending' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                'verified' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                'blocked' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                                'expired' => 'bg-secondary-100 text-secondary-600 dark:bg-secondary-700 dark:text-secondary-400',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm {{ $deviceStatusClasses[$item->status] ?? 'bg-secondary-100' }}">
                            @if($item->status == 'pending')
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> معلق
                            @elseif($item->status == 'verified')
                                <i class="fas fa-check-circle text-xs"></i> مؤكد
                            @elseif($item->status == 'blocked')
                                <i class="fas fa-ban text-xs"></i> محظور
                            @else
                                <i class="fas fa-clock text-xs"></i> منتهي
                            @endif
                        </span>
                    </div>
                </div>
                
                <!-- Attempts -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">عدد المحاولات</span>
                    <div class="flex items-center gap-1">
                        <span class="text-lg font-semibold {{ $item->attempts >= $item->max_attempts ? 'text-rose-600' : 'text-secondary-800' }}">{{ $item->attempts }}</span>
                        <span class="text-secondary-400">/</span>
                        <span class="text-secondary-500">{{ $item->max_attempts }}</span>
                    </div>
                </div>
                
                <!-- IP Address -->
                @if($item->ip_address)
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">عنوان IP</span>
                    <code class="text-secondary-800 font-mono text-sm">{{ $item->ip_address }}</code>
                </div>
                @endif
                
                <!-- Expiry -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">تاريخ الانتهاء</span>
                    <span class="text-secondary-800">{{ $item->expires_at->format('Y-m-d H:i:s') }}</span>
                </div>
                
                <!-- Created At -->
                <div class="flex items-center justify-between py-3">
                    <span class="text-secondary-500 font-medium">تاريخ الإنشاء</span>
                    <span class="text-secondary-600">{{ $item->created_at->format('Y-m-d H:i:s') }}</span>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex flex-wrap gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                @if($item->status == 'pending')
                    <button onclick="approveDeviceAttempt({{ $item->id }})" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        الموافقة على الجهاز
                    </button>
                    <button onclick="blockDeviceAttempt({{ $item->id }})" class="px-5 py-2.5 bg-rose-500 hover:bg-rose-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-ban"></i>
                        حظر المحاولة
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Forms -->
<form id="approve-device-form" method="POST" class="hidden">
    @csrf
</form>
<form id="block-device-form" method="POST" class="hidden">
    @csrf
</form>

<script>
function approveDeviceAttempt(id) {
    confirmDialog('الموافقة على الجهاز', 'هل أنت متأكد من الموافقة على هذا الجهاز؟').then((result) => {
        if (result.isConfirmed) {
            $('#approve-device-form').attr('action', '{{ url("admin/device-verification-attempts") }}/' + id + '/approve');
            $('#approve-device-form').submit();
        }
    });
}

function blockDeviceAttempt(id) {
    confirmDialog('حظر المحاولة', 'هل أنت متأكد من حظر محاولة التحقق هذه؟').then((result) => {
        if (result.isConfirmed) {
            $('#block-device-form').attr('action', '{{ url("admin/device-verification-attempts") }}/' + id + '/block');
            $('#block-device-form').submit();
        }
    });
}
</script>
@endsection