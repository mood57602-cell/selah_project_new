@extends('admin.layouts.master')

@section('title', 'تفاصيل طلب تحقق الهاتف')
@section('page-title', 'تفاصيل طلب تحقق الهاتف')

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.phone-verifications.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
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
                تفاصيل طلب التحقق
            </h5>
        </div>
        
        <div class="p-6">
            <div class="space-y-4">
                <!-- Phone -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">رقم الهاتف</span>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-phone-alt text-secondary-400"></i>
                        <span class="font-mono text-secondary-800 dark:text-white" dir="ltr">{{ $v->phone }}</span>
                    </div>
                </div>
                
                <!-- Code -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">رمز التحقق</span>
                    <code class="px-3 py-1 bg-secondary-100 dark:bg-secondary-700 rounded-lg text-xl font-mono font-bold text-primary-600">{{ $v->code }}</code>
                </div>
                
                <!-- Status -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">الحالة</span>
                    <div>
                        @php
                            $statusClasses = [
                                'pending' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                'verified' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                'blocked' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                                'expired' => 'bg-secondary-100 text-secondary-600 dark:bg-secondary-700 dark:text-secondary-400',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm {{ $statusClasses[$v->status] ?? 'bg-secondary-100' }}">
                            @if($v->status == 'pending')
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> معلق
                            @elseif($v->status == 'verified')
                                <i class="fas fa-check-circle text-xs"></i> مؤكد
                            @elseif($v->status == 'blocked')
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
                        <span class="text-lg font-semibold {{ $v->attempts >= $v->max_attempts ? 'text-rose-600' : 'text-secondary-800' }}">{{ $v->attempts }}</span>
                        <span class="text-secondary-400">/</span>
                        <span class="text-secondary-500">{{ $v->max_attempts }}</span>
                    </div>
                </div>
                
                <!-- Expiry -->
                <div class="flex items-center justify-between py-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500 font-medium">تاريخ الانتهاء</span>
                    <span class="text-secondary-800 {{ $v->isExpired() ? 'text-rose-600' : '' }}">{{ $v->expires_at->format('Y-m-d H:i:s') }}</span>
                </div>
                
                <!-- Created At -->
                <div class="flex items-center justify-between py-3">
                    <span class="text-secondary-500 font-medium">تاريخ الإنشاء</span>
                    <span class="text-secondary-600">{{ $v->created_at->format('Y-m-d H:i:s') }}</span>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex flex-wrap gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                @if($v->status == 'pending')
                    <button onclick="verifyPhone({{ $v->id }})" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        تأكيد التحقق
                    </button>
                    <button onclick="blockPhone({{ $v->id }})" class="px-5 py-2.5 bg-rose-500 hover:bg-rose-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-ban"></i>
                        حظر الطلب
                    </button>
                    <button onclick="resendCode({{ $v->id }})" class="px-5 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-paper-plane"></i>
                        إعادة إرسال الرمز
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Forms -->
<form id="verify-form" method="POST" class="hidden">
    @csrf
</form>
<form id="block-form" method="POST" class="hidden">
    @csrf
</form>
<form id="resend-form" method="POST" class="hidden">
    @csrf
</form>

<script>
function verifyPhone(id) {
    confirmDialog('تأكيد التحقق', 'هل أنت متأكد من تأكيد تحقق هذا الرقم؟').then((result) => {
        if (result.isConfirmed) {
            $('#verify-form').attr('action', '{{ url("admin/phone-verifications") }}/' + id + '/verify');
            $('#verify-form').submit();
        }
    });
}

function blockPhone(id) {
    confirmDialog('حظر الطلب', 'هل أنت متأكد من حظر هذا الطلب؟').then((result) => {
        if (result.isConfirmed) {
            $('#block-form').attr('action', '{{ url("admin/phone-verifications") }}/' + id + '/block');
            $('#block-form').submit();
        }
    });
}

function resendCode(id) {
    confirmDialog('إعادة إرسال الرمز', 'هل أنت متأكد من إعادة إرسال رمز التحقق؟').then((result) => {
        if (result.isConfirmed) {
            $('#resend-form').attr('action', '{{ url("admin/phone-verifications") }}/' + id + '/resend');
            $('#resend-form').submit();
        }
    });
}
</script>
@endsection